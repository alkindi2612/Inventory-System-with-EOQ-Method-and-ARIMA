import os
import re
import sys
import math
import warnings
from datetime import datetime

import pandas as pd
import numpy as np
import pymysql
from statsmodels.tsa.arima.model import ARIMA

warnings.filterwarnings("ignore", category=UserWarning)
warnings.filterwarnings("ignore", category=FutureWarning)


# --------------------------
#  Database config parsing
# --------------------------
def parse_ci_database_config(path_php: str = None):
    """
    Parse CodeIgniter3 application/config/database.php to extract DB credentials.

    If path_php is None, this function will compute the path relative to this file:
      PROJECT_ROOT = os.path.abspath(os.path.join(os.path.dirname(__file__), "..", ".."))
      path_php = os.path.join(PROJECT_ROOT, "application", "config", "database.php")

    Returns dict {host,user,password,database,charset}
    Raises FileNotFoundError with helpful message if not found.
    """
    if path_php is None:
        # __file__ is application/ml/prediksi_arima.py -> go two levels up to project root
        project_root = os.path.abspath(os.path.join(os.path.dirname(__file__), "..", ".."))
        path_php = os.path.join(project_root, "application", "config", "database.php")

    # Try a couple of common alternative locations if the standard one isn't present
    alt_paths = [
        path_php,
        os.path.join(os.path.dirname(path_php), "database.php"),
        os.path.join(os.path.abspath(os.path.join(os.path.dirname(__file__), "..")), "config", "database.php"),
    ]
    found = None
    for p in alt_paths:
        if p and os.path.exists(p):
            found = p
            break

    if not found:
        # Give a clear error telling exactly which path(s) we tried
        tried = "\n  - ".join([os.path.abspath(p) for p in alt_paths if p])
        raise FileNotFoundError(
            "database.php tidak ditemukan. Script mencari file-file berikut:\n"
            f"  - {tried}\n\n"
            "Pastikan file 'application/config/database.php' ada di root proyek CodeIgniter, "
            "atau panggil parse_ci_database_config(path_php='full/path/to/database.php')"
        )

    txt = open(found, "r", encoding="utf-8", errors="ignore").read()

    def pick(key, default=""):
        # pattern matches e.g.   'hostname' => 'localhost'  or "username" => "root"
        m = re.search(r"['\"]%s['\"]\s*=>\s*['\"](.*?)['\"]" % re.escape(key), txt)
        return m.group(1) if m else default

    cfg = {
        "host": pick("hostname", "localhost"),
        "user": pick("username", "root"),
        "password": pick("password", ""),
        "database": pick("database", "db_inventori"),
        "charset": pick("char_set", "utf8mb4") or "utf8mb4",
    }
    # Override database name if needed
    cfg["database"] = "db_inventori"

    # If anything essential missing, warn user
    missing = [k for k, v in cfg.items() if v == "" and k in ("user", "database")]
    if missing:
        sys.stderr.write(f"WARNING: parsing {found} mungkin gagal (kolom {missing} kosong). Anda bisa mengatur koneksi manual.\n")

    return cfg


# --------------------------
#  Database connection
# --------------------------
def connect_db(cfg=None):
    """
    Connect to MySQL using parsed config.
    If cfg is None, we auto-parse database.php.
    """
    if cfg is None:
        cfg = parse_ci_database_config()

    # Basic validation
    if not cfg.get("database"):
        raise RuntimeError("Nama database kosong — periksa database.php atau berikan konfigurasi manual.")

    return pymysql.connect(
        host=cfg.get("host", "localhost"),
        user=cfg.get("user", "root"),
        password=cfg.get("password", ""),
        db=cfg.get("database"),
        charset=cfg.get("charset", "utf8mb4"),
        cursorclass=pymysql.cursors.DictCursor,
        autocommit=True,
    )


# --------------------------
#  Time helpers (robust)
# --------------------------
def _period_range_to_month_start(period_idx):
    try:
        return period_idx.to_timestamp(how="start")
    except Exception:
        return pd.DatetimeIndex([pd.Timestamp(p.year, p.month, 1) for p in period_idx])


def robust_month_start(series_like):
    s = pd.Series(series_like).copy()
    out = pd.to_datetime(s, errors="coerce")

    mask = out.isna()
    if mask.any():
        s2 = s[mask].astype(str).str.strip().str.replace(r"[^\d\-\/A-Za-z ]", "", regex=True)
        guess = pd.to_datetime(s2.str.replace("/", "-").str.replace(r"\s+", ""), errors="coerce")
        need = guess.isna()
        if need.any():
            guess2 = pd.to_datetime(s2.str.replace("/", "-").str.replace(r"\s+", "") + "-01", errors="coerce")
            guess.loc[need] = guess2[need]
        out.loc[mask] = guess

    # try mm-yyyy
    mask = out.isna()
    if mask.any():
        def parse_mmyyyy(x):
            x = str(x).strip().replace("/", "-")
            m = re.match(r"^(\d{1,2})-(\d{4})$", x)
            if not m:
                return pd.NaT
            mm, yy = int(m.group(1)), int(m.group(2))
            if mm < 1 or mm > 12:
                return pd.NaT
            return pd.Timestamp(year=yy, month=mm, day=1)
        out.loc[mask] = s[mask].map(parse_mmyyyy)

    # try integer yyyymm
    mask = out.isna()
    if mask.any():
        def parse_int(x):
            try:
                xi = int(str(x).strip())
            except Exception:
                return pd.NaT
            if xi < 100000 or xi > 999999:
                return pd.NaT
            yy = xi // 100
            mm = xi % 100
            if mm < 1 or mm > 12:
                return pd.NaT
            return pd.Timestamp(year=yy, month=mm, day=1)
        out.loc[mask] = s[mask].map(parse_int)

    out = pd.to_datetime(out, errors="coerce")
    try:
        month_start = out.dt.to_period("M").dt.to_timestamp(how="start")
    except Exception:
        pidx = out.dt.to_period("M")
        month_start = _period_range_to_month_start(pidx)

    month_start.index = s.index
    return month_start


def ensure_monthly_index(ts):
    ts = ts.copy()
    ts.index = robust_month_start(ts.index)
    ts = ts.sort_index()
    if ts.index.has_duplicates:
        ts = ts.groupby(ts.index).sum()
    ts = ts[~ts.index.isna()]
    if ts.empty:
        return ts

    start = ts.index.min().to_period("M")
    end = ts.index.max().to_period("M")
    pr = pd.period_range(start=start, end=end, freq="M")
    try:
        full_idx = pr.to_timestamp(how="start")
    except Exception:
        full_idx = _period_range_to_month_start(pr)
    ts = ts.reindex(full_idx, fill_value=0)
    return ts


# --------------------------
#  ARIMA + DB IO (contoh sederhana)
# --------------------------
def fetch_monthly_demand_from_db(conn):
    """
    Example: aggregate from barang_keluar + detail_barang_keluar (sesuaikan SQL sesuai DB mu)
    Return DataFrame columns: nama_barang, periode, qty
    """
    sql = """
    SELECT d.nama_barang,
           DATE_FORMAT(bk.tgl_keluar, '%Y-%m-01') AS periode,
           SUM(d.jumlah) AS qty
    FROM barang_keluar bk
    JOIN detail_barang_keluar d ON d.no_keluar = bk.no_keluar
    GROUP BY d.nama_barang, DATE_FORMAT(bk.tgl_keluar, '%Y-%m')
    ORDER BY d.nama_barang, periode
    """
    print(f"Query SQL: {sql}")
    
    # Gunakan cursor biasa untuk mendapatkan data yang benar
    with conn.cursor() as cur:
        cur.execute(sql)
        rows = cur.fetchall()
    
    # Convert hasil query ke DataFrame
    if not rows:
        print("Data kosong dari database")
        return pd.DataFrame(columns=['nama_barang', 'periode', 'qty'])
    
    df = pd.DataFrame(rows)
    print(f"Data mentah dari database:\n{df}")
    print(f"Jumlah baris: {df.shape[0]}")
    
    if df.empty:
        return df
    df["periode"] = robust_month_start(df["periode"])
    return df


def grid_arima(y):
    if (y <= 0).all():
        y = y + 1
    best_model = None
    best_aic = None
    for d in (0, 1):
        for p in (0, 1, 2):
            for q in (0, 1, 2):
                try:
                    model = ARIMA(y, order=(p, d, q), enforce_stationarity=False, enforce_invertibility=False).fit()
                    aic = getattr(model, "aic", None)
                    if aic is None:
                        continue
                    if best_aic is None or aic < best_aic:
                        best_aic = aic
                        best_model = model
                except Exception:
                    continue
    if best_model is None:
        best_model = ARIMA(y, order=(0, 1, 1), enforce_stationarity=False, enforce_invertibility=False).fit()
    return best_model


def write_predictions(conn, preds):
    if not preds:
        return
    with conn.cursor() as cur:
        for r in preds:
            pid = int(r["barang_id"])
            per = r["periode"]
            per_value = per.date() if hasattr(per, "date") else per
            val = int(round(max(0, float(r["permintaan_prediksi"]))))
            cur.execute("DELETE FROM prediksi_demand WHERE id=%s AND periode=%s", (pid, per_value))
            cur.execute("INSERT INTO prediksi_demand (id, periode, permintaan_prediksi) VALUES (%s,%s,%s)", (pid, per_value, val))


def compute_and_write_eoq(conn, agg_forecasts):
    if not agg_forecasts:
        return
    with conn.cursor() as cur:
        for barang_id, stats in agg_forecasts.items():
            cur.execute("SELECT biaya_pemesanan, biaya_penyimpanan, lead_time, safety_stock FROM barang WHERE id=%s", (barang_id,))
            row = cur.fetchone()
            if not row:
                continue
            D = max(stats.get("annual", 0.0), 0.0)
            S = float(row.get("biaya_pemesanan") or 0.0)
            H = float(row.get("biaya_penyimpanan") or 0.0)
            if H <= 0:
                H = 1.0
            eoq = int(round(math.sqrt((2.0 * D * max(S, 1.0)) / H))) if D > 0 else 0
            monthly_mean = max(stats.get("monthly_mean", 0.0), 0.0)
            d_per_day = monthly_mean / 30.0
            lead_time = int(row.get("lead_time") or 0)
            safety_stock = int(row.get("safety_stock") or 0)
            reorder_point = int(round(safety_stock + d_per_day * lead_time))
            total_biaya = float(math.sqrt(2 * D * H * S)) if D > 0 else 0.0

            cur.execute("DELETE FROM eoq_calculation WHERE barang_id=%s", (barang_id,))
            cur.execute(
                """INSERT INTO eoq_calculation
                   (barang_id, permintaan_tahunan, biaya_pemesanan, biaya_penyimpanan, lead_time, safety_stock, eoq, reorder_point, total_biaya)
                   VALUES (%s,%s,%s,%s,%s,%s,%s,%s,%s)""",
                (barang_id, int(round(D)), S, H, lead_time, safety_stock, eoq, reorder_point, total_biaya)
            )


# --------------------------
#  Main
# --------------------------
def main():
    print("="*60)
    print("MEMULAI PREDIKSI ARIMA DAN PERHITUNGAN EOQ")
    print("="*60)
    try:
        cfg = parse_ci_database_config()   # otomatis cari file di PROJECT_ROOT/application/config/database.php
        print(f"\nKonfigurasi Database: {cfg}")
    except FileNotFoundError as e:
        print("ERROR:", e)
        print("Solusi cepat: jalankan script dari root proyek atau berikan path database.php secara eksplisit.")
        return

    try:
        conn = connect_db(cfg)
        print("✓ Berhasil terhubung ke database")
    except Exception as e:
        print(f"✗ Gagal terhubung ke database: {e}")
        return

    try:
        print("\n" + "="*60)
        print("MENGAMBIL DATA PENJUALAN")
        print("="*60)
        
        df = fetch_monthly_demand_from_db(conn)
        print(f"\nJumlah data: {df.shape[0]} baris")
        print(f"\nData yang diproses:\n{df}")
        if df.empty:
            print("\n⚠ Data kosong, tidak ada yang diproses.")
            conn.close()
            return

        # Ambil data barang
        with conn.cursor() as cur:
            cur.execute("SELECT id, nama_barang FROM barang")
            barang_rows = cur.fetchall()
        barang_df = pd.DataFrame(barang_rows)
        print(f"\nData barang:\n{barang_df}")
        nama_to_ids = barang_df.groupby("nama_barang")["id"].apply(list).to_dict()
        print(f"\nMapping nama ke ID: {nama_to_ids}")

        preds = []
        agg = {}
        horizon = 12

        print("\n" + "="*60)
        print("MEMPROSES PREDIKSI ARIMA")
        print("="*60)
        
        for nama_barang, g in df.groupby("nama_barang"):
            print(f"\n→ Memproses: {nama_barang}")
            ts = g[["periode", "qty"]].copy()
            ts = ts.set_index("periode")["qty"]
            ts = ensure_monthly_index(ts)
            print(f"  Time series: {ts}")
            if ts.empty:
                print(f"  ⚠ Dilewati karena data kosong setelah konversi")
                continue
            y = ts.astype(float).fillna(0.0)
            print(f"  Data untuk prediksi:\n{y}")

            if y.shape[0] < 3:
                avg = float(y.mean())
                fc_vals = [avg] * horizon
                print(f"  ⚠ Data terbatas (<3 bulan), menggunakan rata-rata: {avg:.2f}")
            else:
                try:
                    print(f"  Menjalankan model ARIMA...")
                    model = grid_arima(y)
                    fc = model.get_forecast(steps=horizon)
                    fc_vals = fc.predicted_mean.clip(lower=0).tolist()
                    print(f"  ✓ Model ARIMA berhasil dijalankan")
                except Exception as e:
                    avg = float(y.tail(3).mean())
                    fc_vals = [avg] * horizon
                    print(f"  ⚠ Error ARIMA, menggunakan rata-rata 3 bulan terakhir: {avg:.2f}")
            
            print(f"  Hasil prediksi 12 bulan ke depan:")
            for i, val in enumerate(fc_vals, 1):
                print(f"    Bulan {i}: {val:.2f}")

            last = ts.index.max()
            start = (last + pd.offsets.MonthBegin())
            future_idx = pd.date_range(start=start, periods=horizon, freq="MS")

            ids = nama_to_ids.get(nama_barang, [])
            print(f"  ID Barang yang terkait: {ids}")
            if not ids:
                print(f"  ⚠ Dilewati karena tidak ada ID barang yang cocok")
                continue

            for id in ids:
                for idx, val in zip(future_idx, fc_vals):
                    preds.append({"barang_id": int(id), "periode": idx, "permintaan_prediksi": float(val)})

                agg[int(id)] = {"annual": float(np.sum(fc_vals)), "monthly_mean": float(np.mean(fc_vals))}
                print(f"  Permintaan Tahunan: {np.sum(fc_vals):.2f}")
                print(f"  Rata-rata Bulanan: {np.mean(fc_vals):.2f}")

        print("\n" + "="*60)
        print("MENYIMPAN HASIL KE DATABASE")
        print("="*60)
        print(f"Total prediksi yang akan disimpan: {len(preds)} baris")
        print(f"Total perhitungan EOQ: {len(agg)} barang")
        
        write_predictions(conn, preds)
        print("✓ Prediksi berhasil disimpan ke tabel 'prediksi_demand'")
        
        compute_and_write_eoq(conn, agg)
        print("✓ Perhitungan EOQ berhasil disimpan ke tabel 'eoq_calculation'")
        
        print("\n" + "="*60)
        print(f"SELESAI! Berhasil menyimpan {len(preds)} prediksi dan {len(agg)} EOQ")
        print("="*60)
    except Exception as e:
        import traceback
        print(f"\n✗ Error: {e}")
        print("\nDetail error:")
        traceback.print_exc()
    finally:
        conn.close()
        print("\nKoneksi database ditutup.")


if __name__ == "__main__":
    main()
