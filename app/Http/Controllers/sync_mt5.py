import time
from datetime import datetime, timedelta
import MetaTrader5 as mt5
import requests

LARAVEL_URL = "http://127.0.0.1:8000/mt5/sync"
tickets_enviados = set()

def conectar_mt5():
    if not mt5.initialize():
        print("Error al conectar con MetaTrader 5:", mt5.last_error())
        return False
    print("Conectado a MetaTrader 5 correctamente.")
    return True

def sincronizar_historial():
    # Lee todo el historial desde hace 1 año hasta mañana (por diferencias de zona horaria del broker)
    fecha_inicio = datetime.now() - timedelta(days=365)
    fecha_fin = datetime.now() + timedelta(days=1)

    deals = mt5.history_deals_get(fecha_inicio, fecha_fin)
    if deals is None:
        return

    for deal in deals:
        # DEAL_ENTRY_OUT (1) significa operación cerrada con Profit real
        if deal.entry != mt5.DEAL_ENTRY_OUT:
            continue

        if deal.ticket in tickets_enviados:
            continue

        # Limpia el punto final del broker (ej. "gbpusd." -> "GBPUSD")
        par_limpio = deal.symbol.replace(".", "").upper()
        fecha_trade = datetime.fromtimestamp(deal.time).strftime("%Y-%m-%d")
        resultado = round(deal.profit, 2)

        if resultado == 0:
            tickets_enviados.add(deal.ticket)
            continue

        payload = {
            "trade_date": fecha_trade,
            "pair": par_limpio,
            "setup": "MT5",
            "lot": round(deal.volume, 2),
            "result": resultado,
        }

        try:
            resp = requests.post(LARAVEL_URL,json=payload,headers={"Accept": "application/json"},timeout=5)
            if resp.status_code == 201:
                print(f"[NUEVO] Ticket #{deal.ticket} | {par_limpio} | Lote: {deal.volume} | Profit: ${resultado}")
            elif resp.status_code == 200:
                print(f"[YA EXISTÍA] Ticket #{deal.ticket} ({par_limpio})")
            else:
                error_info = resp.json()
                print(f"[ERROR {resp.status_code}] {error_info.get('message')}")
            tickets_enviados.add(deal.ticket)
        except requests.exceptions.RequestException as e:
            print("No se pudo conectar con Laravel (¿está corriendo php artisan serve?):", e)
            break

if __name__ == "__main__":
    if conectar_mt5():
        print("Vaciando historial de MT5 y monitoreando nuevos trades cada 5 segundos...")
        try:
            while True:
                sincronizar_historial()
                time.sleep(5)
        except KeyboardInterrupt:
            print("\nSincronización detenida.")
        finally:
            mt5.shutdown()