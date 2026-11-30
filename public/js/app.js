/**
 * ============================================================================
 * CLASE 1: SecurityGuard
 * Sanitización XSS, protección de parámetros y validación de fechas.
 * ============================================================================
 */
class SecurityGuard {
  static sanitize(input) {
    if (typeof input !== 'string') return '';
    const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#x27;', '/': '&#x2F;' };
    return input.replace(/[&<>"'/]/ig, (m) => map[m]).trim();
  }

  static validateTradeInput({ date, pair, setup, lot, result }) {
    const allowedPairs = ['GBPJPY', 'EURUSD', 'GBPUSD', 'CADCHF', 'SPX500', 'USDGBCPY'];
    const allowedSetups = ['SMC', 'BRK', 'FVG', 'CRT'];

    if (!date || date.length < 3 || date.length > 12) {
      return { valid: false, msg: 'Formato de fecha inválido (Ejemplo: 19 SEP).' };
    }
    if (!allowedPairs.includes(pair)) {
      return { valid: false, msg: 'Activo no autorizado por el filtro de seguridad.' };
    }
    if (!allowedSetups.includes(setup)) {
      return { valid: false, msg: 'Estrategia (Setup) no reconocida.' };
    }
    if (isNaN(lot) || lot < 0.01 || lot > 50) {
      return { valid: false, msg: 'Protección de riesgo: El lotaje debe estar entre 0.01 y 50.00.' };
    }
    if (isNaN(result) || result === 0 || Math.abs(result) > 100000) {
      return { valid: false, msg: 'Ingresa un resultado monetario válido distinto de cero.' };
    }
    return { valid: true };
  }

  static validateDateRange(startStr, endStr) {
    const start = new Date(startStr);
    const end = new Date(endStr);
    if (isNaN(start.getTime()) || isNaN(end.getTime())) {
      return { valid: false, msg: 'Las fechas seleccionadas no son válidas.' };
    }
    if (start > end) {
      return { valid: false, msg: 'Protección de filtro: La fecha inicial no puede ser mayor a la final.' };
    }
    return { valid: true };
  }
}

/**
 * ============================================================================
 * CLASE 2: LiveTreemapEngine
 * Motor de Treemap en Vivo: Calcula pesos reales, reajusta tamaños de bloques
 * y simula ticks de mercado en tiempo real con colores crayola dinámicos.
 * ============================================================================
 */
class LiveTreemapEngine {
  constructor(containerId, onSelectAsset) {
    this.container = document.getElementById(containerId);
    this.onSelectAsset = onSelectAsset;
    this.isLive = true;
    this.timer = null;

    // Activos del Treemap con sus valores base y rendimiento en tiempo real
    this.assets = [
      { id: 'eq', name: 'Total\nEquity', rawName: 'Total Equity', value: 3200, change: 1.45, baseColor: 'crayon-green' },
      { id: 'tj', name: 'Trading\nJournal', rawName: 'GBPJPY', value: 2200, change: 0.85, baseColor: 'crayon-teal' },
      { id: 'em', name: 'Emission\nBank', rawName: 'EURUSD', value: 1100, change: -0.42, baseColor: 'crayon-brown' },
      { id: 'tk', name: 'Taukian\nProfit', rawName: 'GBPUSD', value: 1000, change: -0.95, baseColor: 'crayon-red' },
      { id: 'bb', name: 'Basis\nBerry', rawName: 'CADCHF', value: 750, change: -0.30, baseColor: 'crayon-red' },
      { id: 'cb', name: 'Central\nBank', rawName: 'SPX500', value: 650, change: 0.15, baseColor: 'crayon-brown' },
      { id: 'le', name: 'Landlord\nEnergy', rawName: 'SPX500', value: 680, change: 1.12, baseColor: 'crayon-green' },
      { id: 'qp', name: 'Quaker\nPechgi', rawName: 'GBPJPY', value: 850, change: 0.64, baseColor: 'crayon-teal' },
      { id: 'qpe', name: 'Quaker\nPeach', rawName: 'EURUSD', value: 540, change: -0.55, baseColor: 'crayon-coral' },
      { id: 'skk', name: 'Sarah\nKlenk', rawName: 'GBPUSD', value: 520, change: 0.78, baseColor: 'crayon-green' },
      { id: 'sk', name: 'Sarah\nKlen', rawName: 'CADCHF', value: 450, change: -0.25, baseColor: 'crayon-brown' }
    ];
  }

  // Sincroniza el peso de los bloques según las operaciones reales del usuario
  syncWithJournal(trades) {
    const netProfit = trades.reduce((acc, t) => acc + t.result, 0);
    this.assets[0].value = Math.max(1500, 3200 + netProfit * 2);
    this.assets[0].change = parseFloat(((netProfit / 15400) * 100).toFixed(2));

    const gbpTrades = trades.filter(t => t.pair === 'GBPJPY').reduce((a, b) => a + b.result, 0);
    this.assets[1].value = Math.max(900, 2000 + gbpTrades * 2.5);

    this.render();
  }

  // Asigna dimensiones de rejilla CSS según la jerarquía de valor actual
  getSpanClasses(index) {
    const spans = [
      'grid-column: span 4; grid-row: span 3; font-size: 1.05rem;',
      'grid-column: span 4; grid-row: span 2;',
      'grid-column: span 2; grid-row: span 2; font-size: 0.76rem;',
      'grid-column: span 2; grid-row: span 2; font-size: 0.76rem;',
      'grid-column: span 3; grid-row: span 1;',
      'grid-column: span 2; grid-row: span 1; font-size: 0.75rem;',
      'grid-column: span 3; grid-row: span 1; font-size: 0.75rem;',
      'grid-column: span 4; grid-row: span 2;',
      'grid-column: span 3; grid-row: span 1;',
      'grid-column: span 2; grid-row: span 2;',
      'grid-column: span 3; grid-row: span 1;'
    ];
    return spans[index] || 'grid-column: span 2; grid-row: span 1;';
  }

  // Determina el color crayola en vivo según el rendimiento positivo/negativo
  getDynamicColor(asset) {
    if (asset.change >= 0.5) return 'crayon-green';
    if (asset.change > 0) return 'crayon-teal';
    if (asset.change <= -0.5) return 'crayon-red';
    return asset.baseColor;
  }

  render() {
    if (!this.container) return;
    const totalVal = this.assets.reduce((acc, a) => acc + a.value, 0);

    // Ordenamos los primeros 4 bloques principales por su peso real en el portafolio
    const topFour = this.assets.slice(0, 4).sort((a, b) => b.value - a.value);
    const rest = this.assets.slice(4);
    const ordered = [...topFour, ...rest];

    let html = '';
    ordered.forEach((asset, idx) => {
      const weightPct = ((asset.value / totalVal) * 100).toFixed(1) + '%';
      const sign = asset.change >= 0 ? '+' : '';
      const colorClass = this.getDynamicColor(asset);
      const styleSpan = this.getSpanClasses(idx);
      const formattedLabel = SecurityGuard.sanitize(asset.name).replace('\n', '<br>');

      html += `
        <div class="tm-item ${colorClass}" style="${styleSpan}" 
             data-asset="${SecurityGuard.sanitize(asset.rawName)}" 
             data-weight="${weightPct}"
             title="Valor asignado: $${asset.value.toFixed(0)} (${weightPct})">
          <div>
            <span>${formattedLabel}</span>
            <span class="tm-live-delta">${sign}${asset.change.toFixed(2)}%</span>
          </div>
        </div>
      `;
    });

    // Cluster de diversificación (activos menores en vivo)
    const clusterColors = ['crayon-brown', 'crayon-teal', 'crayon-red', 'crayon-orange', 'crayon-green', 'crayon-gray'];
    const shuffled = clusterColors.sort(() => 0.5 - Math.random());
    html += `
      <div class="tm-cluster" title="Cluster de Diversificación en Vivo">
        <div class="${shuffled[0]}"></div>
        <div class="${shuffled[1]}"></div>
        <div class="${shuffled[2]}"></div>
        <div class="${shuffled[3]}"></div>
        <div class="${shuffled[4]}"></div>
        <div class="${shuffled[5]}"></div>
      </div>
    `;

    this.container.innerHTML = html;
  }

  startLiveFeed() {
    if (this.timer) clearInterval(this.timer);
    this.timer = setInterval(() => {
      if (!this.isLive) return;
      // Simular fluctuación de precios en vivo
      this.assets.forEach(a => {
        const delta = (Math.random() - 0.48) * 0.35;
        a.change = parseFloat((a.change + delta).toFixed(2));
        a.value = Math.max(350, a.value * (1 + delta / 100));
      });
      this.render();
    }, 2600);
  }

  toggleLive() {
    this.isLive = !this.isLive;
    return this.isLive;
  }
}

/**
 * ============================================================================
 * CLASE 3: SPXChartRenderer
 * Renderiza el gráfico de velas japonesas interactivo y medias móviles.
 * ============================================================================
 */
class SPXChartRenderer {
  constructor(svgId) {
    this.svg = document.getElementById(svgId);
    this.currentSymbol = 'SPX 500';
  }

  generateCandles(seedMultiplier = 1) {
    const pattern = [
      { o: 135, c: 125, h: 118, l: 142 }, { o: 125, c: 115, h: 108, l: 130 },
      { o: 115, c: 128, h: 110, l: 135 }, { o: 128, c: 145, h: 122, l: 155 },
      { o: 145, c: 162, h: 140, l: 170 }, { o: 162, c: 150, h: 145, l: 168 },
      { o: 150, c: 172, h: 148, l: 178 }, { o: 172, c: 160, h: 155, l: 176 },
      { o: 160, c: 138, h: 130, l: 165 }, { o: 138, c: 120, h: 112, l: 142 },
      { o: 120, c: 92,  h: 82,  l: 125 }, { o: 92,  c: 105, h: 88,  l: 115 },
      { o: 105, c: 78,  h: 70,  l: 110 }, { o: 78,  c: 65,  h: 55,  l: 85  },
      { o: 65,  c: 76,  h: 60,  l: 84  }, { o: 76,  c: 88,  h: 72,  l: 96  },
      { o: 88,  c: 108, h: 84,  l: 115 }, { o: 108, c: 98,  h: 92,  l: 114 },
      { o: 98,  c: 122, h: 94,  l: 128 }, { o: 122, c: 102, h: 95,  l: 126 },
      { o: 102, c: 74,  h: 65,  l: 106 }, { o: 74,  c: 52,  h: 44,  l: 80  }
    ];

    return pattern.map((d, i) => {
      const shift = Math.sin(i * seedMultiplier) * 12;
      return {
        o: Math.round(Math.min(180, Math.max(40, d.o + shift))),
        c: Math.round(Math.min(180, Math.max(40, d.c + shift))),
        h: Math.round(Math.min(180, Math.max(32, d.h + shift))),
        l: Math.round(Math.min(190, Math.max(48, d.l + shift)))
      };
    });
  }

  render(symbol = 'SPX 500', seed = 1) {
    if (!this.svg) return;
    this.currentSymbol = symbol;
    const candles = this.generateCandles(seed);

    let svgContent = `
      <line x1="10" y1="45" x2="440" y2="45" stroke="#ddd" stroke-dasharray="3,3" />
      <line x1="10" y1="95" x2="440" y2="95" stroke="#ddd" stroke-dasharray="3,3" />
      <line x1="10" y1="145" x2="440" y2="145" stroke="#ddd" stroke-dasharray="3,3" />
    `;

    candles.forEach((d, idx) => {
      const x = 18 + idx * 19;
      const isBull = d.c < d.o;
      const volHeight = 14 + (((idx + Math.round(seed * 3)) * 7) % 24);
      const yVol = 220 - volHeight;
      const color = isBull ? '#74c69d' : '#f28482';
      svgContent += `<rect x="${x - 5}" y="${yVol}" width="10" height="${volHeight}" fill="${color}" stroke="#222" stroke-width="1" opacity="0.85" />`;
    });

    const maOffsets = [-8, 6, 20, 34];
    maOffsets.forEach((offset, mIdx) => {
      const points = candles.map((d, idx) => {
        const x = 18 + idx * 19;
        const y = Math.min(185, Math.max(30, ((d.o + d.c) / 2) + offset));
        return `${x},${y}`;
      }).join(' ');
      const strokeColor = mIdx === 0 ? '#1d3557' : '#457b9d';
      svgContent += `<polyline fill="none" stroke="${strokeColor}" stroke-width="2" points="${points}" style="filter: url(#crayon-stroke);" />`;
    });

    candles.forEach((d, idx) => {
      const x = 18 + idx * 19;
      const isBull = d.c < d.o;
      const topY = Math.min(d.o, d.c);
      const bodyHeight = Math.max(6, Math.abs(d.c - d.o));
      const fill = isBull ? '#40916c' : '#e63946';

      const openPrice = (1600 - d.o * 2.2).toFixed(2);
      const closePrice = (1600 - d.c * 2.2).toFixed(2);
      const highPrice = (1600 - d.h * 2.2).toFixed(2);
      const lowPrice = (1600 - d.l * 2.2).toFixed(2);

      svgContent += `
        <g class="interactive-candle" style="cursor: crosshair;"
           data-open="${openPrice}" data-high="${highPrice}" data-low="${lowPrice}" data-close="${closePrice}">
          <line x1="${x}" y1="${d.h}" x2="${x}" y2="${d.l}" stroke="#111" stroke-width="1.8" />
          <rect x="${x - 5}" y="${topY}" width="10" height="${bodyHeight}" fill="${fill}" stroke="#111" stroke-width="1.6" />
        </g>
      `;
    });

    svgContent += `
      <text x="445" y="32" font-size="11" font-weight="bold" fill="#222">1800.00</text>
      <rect x="442" y="42" width="54" height="18" rx="3" fill="#52b788" stroke="#111" stroke-width="1.5" />
      <text x="446" y="55" font-size="11" font-weight="bold" fill="#111">1122.23</text>
      <text x="445" y="82" font-size="11" font-weight="bold" fill="#222">1900.00</text>
      <rect x="442" y="92" width="54" height="18" rx="3" fill="#f4a261" stroke="#111" stroke-width="1.5" />
      <text x="446" y="105" font-size="11" font-weight="bold" fill="#111">3300.55</text>
      <text x="445" y="135" font-size="11" font-weight="bold" fill="#222">1300.00</text>
      <text x="445" y="175" font-size="11" font-weight="bold" fill="#222">1200.00</text>
      <text x="445" y="212" font-size="11" font-weight="bold" fill="#222">1000.00</text>
    `;

    this.svg.innerHTML = svgContent;
  }
}

/**
 * ============================================================================
 * CLASE 4: DashboardSynchronizer
 * Actualiza KPIs, Donut, Risk Management, Subpágina de Análisis y News Feed.
 * ============================================================================
 */
class DashboardSynchronizer {
  static updateAll(trades, treemapEngine) {
    const baseCapital = 15124.70;
    const netProfit = trades.reduce((acc, t) => acc + t.result, 0);
    const totalEquity = baseCapital + netProfit;

    $('#kpi-total-equity').text(`$${(totalEquity / 1000).toFixed(1)}k`);
    const profitInK = ((1200 + netProfit) / 1000).toFixed(2);
    const profitSign = (1200 + netProfit) >= 0 ? '+' : '';
    $('#kpi-total-profit').html(`${profitSign}${profitInK}k <span class="text-dark">Profit</span>`);

    // Actualizar Donut
    const wins = trades.filter(t => t.result > 0).length;
    const winRatio = trades.length > 0 ? Math.round((wins / trades.length) * 100) : 50;
    const equityShare = Math.min(70, Math.max(40, Math.round(50 + (netProfit / 50))));
    const sparkShare = Math.max(10, 85 - equityShare);
    const winShare = 100 - equityShare - sparkShare;

    const circ = 264;
    const seg1 = Math.round((equityShare / 100) * circ);
    const seg2 = Math.round((sparkShare / 100) * circ);
    const seg3 = circ - seg1 - seg2;

    const circles = $('.donut-svg .donut-seg');
    if (circles.length >= 3) {
      $(circles[0]).attr('stroke-dasharray', `${seg1} ${circ}`).attr('stroke-dashoffset', '0').data('label', `Equity: ${equityShare}%`);
      $(circles[1]).attr('stroke-dasharray', `${seg2} ${circ}`).attr('stroke-dashoffset', `-${seg1}`).data('label', `Sparkline: ${sparkShare}%`);
      $(circles[2]).attr('stroke-dasharray', `${seg3} ${circ}`).attr('stroke-dashoffset', `-${seg1 + seg2}`).data('label', `Win Rate: ${winShare}%`);
    }

    // Actualizar Barras de Risk Management
    const stage = $('.risk-bars-stage');
    if (stage.length) {
      const baseBars = [-62, -44, 50.21, -75, 39.10, 28.40, 64];
      const recentResults = trades.slice(0, 7).map(t => t.result / 3.2);
      const combined = [...recentResults, ...baseBars].slice(0, 7);

      let barsHtml = '<div class="break-even-line"></div>';
      combined.forEach((val) => {
        const isUp = val >= 0;
        const heightPx = Math.min(78, Math.max(14, Math.round(Math.abs(val))));
        const dirClass = isUp ? 'r-bar-up crayon-teal' : 'r-bar-down crayon-red';
        const label = isUp ? `Ganancia: +${val.toFixed(2)}` : `Pérdida: ${val.toFixed(2)}`;
        barsHtml += `
          <div class="r-bar-col">
            <div class="r-bar ${dirClass}" style="height: ${heightPx}px;" title="${label}"></div>
          </div>
        `;
      });
      stage.html(barsHtml);
    }

    // Actualizar desglose en la Subpágina de Análisis de Datos
    const setups = ['SMC', 'BRK', 'FVG', 'CRT'];
    let breakdownHtml = '';
    setups.forEach(st => {
      const stTrades = trades.filter(t => t.setup === st);
      const sum = stTrades.reduce((a, b) => a + b.result, 0);
      const count = stTrades.length;
      const barColor = sum >= 0 ? 'crayon-green' : 'crayon-red';
      const widthPct = Math.min(100, Math.max(15, count * 25));
      breakdownHtml += `
        <div class="mb-3">
          <div class="d-flex justify-content-between small font-weight-bold mb-1">
            <span>Estrategia ${st} (${count} ops)</span>
            <span>${sum >= 0 ? '+' : ''}$${sum.toFixed(2)} USD</span>
          </div>
          <div class="border border-dark rounded p-1 bg-white">
            <div class="${barColor}" style="height: 14px; width: ${widthPct}%; border-radius: 3px; border: 1px solid #111;"></div>
          </div>
        </div>
      `;
    });
    $('#setup-analytics-breakdown').html(breakdownHtml);

    if (treemapEngine) {
      treemapEngine.syncWithJournal(trades);
    }
  }

  static pushNewsEvent(headline, subtitle = 'Actualización en tiempo real') {
    const now = new Date();
    const timeStr = now.toTimeString().slice(0, 5);
    const safeHeadline = SecurityGuard.sanitize(headline);
    const safeSub = SecurityGuard.sanitize(subtitle);

    const newItem = `
      <li class="news-item d-flex py-2 border-bottom border-secondary" style="background: rgba(216,243,220,0.35);">
        <div class="news-time pr-3 font-weight-bold">${timeStr}</div>
        <div class="news-content">
          <div class="news-headline font-weight-bold">${safeHeadline}</div>
          <small class="text-muted">${safeSub}</small>
        </div>
      </li>
    `;

    const list = $('#news-feed-container');
    list.prepend(newItem);
    if (list.children('li').length > 4) {
      list.children('li').last().remove();
    }
  }
}

/**
 * ============================================================================
 * CLASE 5: TradingJournalManager
 * Administra la bitácora, persistencia en localStorage y filtros.
 * ============================================================================
 */
class TradingJournalManager {
  constructor(treemapEngine) {
    this.storageKey = 'smt_sketch_trades_v2';
    this.treemapEngine = treemapEngine;
    this.sortAscending = false;

    const saved = localStorage.getItem(this.storageKey);
    if (saved) {
      try {
        this.trades = JSON.parse(saved);
      } catch (e) {
        this.trades = this.getDefaultTrades();
      }
    } else {
      this.trades = this.getDefaultTrades();
    }
    this.tbody = document.getElementById('journal-tbody');
  }

  getDefaultTrades() {
    return [
      { id: 1, date: '18 SEP', isoDate: '2026-09-18', pair: 'GBPJPY', setup: 'SMC', lot: 0.5, result: 230.10 },
      { id: 2, date: '17 SEP', isoDate: '2026-09-17', pair: 'EURUSD', setup: 'BRK', lot: 1.0, result: -110.00 },
      { id: 3, date: '16 SEP', isoDate: '2026-09-16', pair: 'USDGBCPY', setup: 'SMC', lot: 0.7, result: 155.20 }
    ];
  }

  save() {
    localStorage.setItem(this.storageKey, JSON.stringify(this.trades));
  }

  addTrade(rawTrade) {
    const check = SecurityGuard.validateTradeInput(rawTrade);
    if (!check.valid) return check;

    const todayIso = new Date().toISOString().split('T')[0];
    const cleanTrade = {
      id: Date.now(),
      date: SecurityGuard.sanitize(rawTrade.date.toUpperCase()),
      isoDate: todayIso,
      pair: SecurityGuard.sanitize(rawTrade.pair),
      setup: SecurityGuard.sanitize(rawTrade.setup),
      lot: parseFloat(rawTrade.lot),
      result: parseFloat(rawTrade.result)
    };

    this.trades.unshift(cleanTrade);
    this.save();
    this.render();

    const tipo = cleanTrade.result > 0 ? 'PROFIT' : 'LOSS';
    DashboardSynchronizer.pushNewsEvent(
      `Bitácora (${cleanTrade.date}): ${cleanTrade.pair} [${cleanTrade.setup}] -> ${tipo} $${cleanTrade.result.toFixed(2)}`,
      `Lotes: ${cleanTrade.lot.toFixed(2)} | Impacto reflejado en Treemap`
    );

    return { valid: true };
  }

  deleteTrade(id) {
    if (this.trades.length <= 1) {
      UIController.showAlert('Protección activa: El Trading Journal debe conservar al menos 1 operación.', 'warning');
      return;
    }
    this.trades = this.trades.filter(t => t.id !== id);
    this.save();
    this.render();
  }

  toggleSortByDate() {
    this.sortAscending = !this.sortAscending;
    this.trades.reverse();
    this.render();
  }

  render(dateRange = null) {
    if (!this.tbody) return;
    this.tbody.innerHTML = '';

    let list = [...this.trades];
    if (dateRange && dateRange.start && dateRange.end) {
      const s = new Date(dateRange.start);
      const e = new Date(dateRange.end);
      list = list.filter(t => {
        if (!t.isoDate) return true;
        const d = new Date(t.isoDate);
        return d >= s && d <= e;
      });
    }

    let netProfit = 0, grossProfit = 0, grossLoss = 0, wins = 0;

    list.forEach(trade => {
      netProfit += trade.result;
      if (trade.result > 0) {
        wins++;
        grossProfit += trade.result;
      } else {
        grossLoss += Math.abs(trade.result);
      }

      const isProfit = trade.result > 0;
      const formattedResult = (isProfit ? '+' : '') + trade.result.toFixed(2);
      const pillClass = isProfit ? 'crayon-green-soft' : 'crayon-red-soft';
      const statusText = isProfit ? 'PROFIT' : 'LOSS';

      const tr = document.createElement('tr');
      tr.style.cursor = 'pointer';
      tr.setAttribute('data-pair', trade.pair);
      tr.innerHTML = `
        <td>${trade.date}</td>
        <td class="font-weight-bold">${trade.pair}</td>
        <td><span class="badge badge-light border border-dark">${trade.setup}</span></td>
        <td>${trade.lot.toFixed(1)}</td>
        <td><span class="sketch-pill ${pillClass}">${formattedResult}</span></td>
        <td><span class="sketch-pill ${pillClass}">${statusText}</span></td>
        <td class="text-right">
          <button type="button" class="btn btn-sm text-danger p-0 btn-del-trade" data-id="${trade.id}">
            <i class="bi bi-x-circle"></i>
          </button>
        </td>
      `;
      this.tbody.appendChild(tr);
    });

    const totalOps = list.length;
    const winRate = totalOps > 0 ? ((wins / totalOps) * 100).toFixed(1) : '0.0';
    const profitFactor = grossLoss > 0 ? (grossProfit / grossLoss).toFixed(2) : grossProfit.toFixed(2);
    const sign = netProfit >= 0 ? '+' : '-';

    $('#summary-net-profit').text(`Ganancia Neta: ${sign}$${Math.abs(netProfit).toFixed(2)}`);
    $('#summary-win-rate').text(`Tasa Victorias: ${winRate}%`);
    $('#summary-profit-factor').text(`Factor Ganancia: ${profitFactor}`);
    $('#summary-total-ops').text(`Operaciones: ${totalOps}`);
    $('#kpi-win-rate').text(`${Math.round(winRate)}%`);

    DashboardSynchronizer.updateAll(this.trades, this.treemapEngine);
  }
}

/**
 * ============================================================================
 * CLASE 6: UIController & SubpageRouter
 * Controla la navegación entre las 6 subpáginas y todos los eventos de UI.
 * ============================================================================
 */
class UIController {
  static showAlert(message, type = 'info') {
    const safeMsg = SecurityGuard.sanitize(message);
    const html = `
      <div class="alert alert-${type} alert-dismissible fade show sketch-card py-2 px-3 mb-3" role="alert">
        <strong><i class="bi bi-shield-check mr-1"></i> Aviso:</strong> ${safeMsg}
        <button type="button" class="close py-2" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    `;
    $('#security-alert-container').html(html);
  }

  static switchSubpage(targetId, routeText, pageTitle) {
    $('.subpage-section').addClass('d-none');
    $(`#${targetId}`).removeClass('d-none');
    if (routeText) $('#current-route-label').text(routeText);
    if (pageTitle) $('#main-page-title').text(pageTitle);
  }

  static init(journal, spxChart, treemapEngine) {
    // 1. Router de Subpáginas en la barra lateral
    $('.sketch-nav-btn').on('click', function(e) {
      e.preventDefault();
      $('.sketch-nav-btn').removeClass('active');
      $(this).addClass('active');

      const target = $(this).data('target');
      const route = $(this).data('route');
      const title = $(this).data('title');
      UIController.switchSubpage(target, route, title);
    });

    // Botón para volver rápidamente al Panel Central desde cualquier subpágina
    $('.btn-volver-inicio').on('click', function() {
      $('.sketch-nav-btn').removeClass('active');
      $('.sketch-nav-btn[data-target="view-dashboard"]').addClass('active');
      UIController.switchSubpage('view-dashboard', '/panel-central', 'Bosquejo — Smart Money Tracker');
    });

    // 2. Pausar / Reanudar el Treemap en Vivo
    $('#btn-toggle-live-treemap').on('click', function() {
      const active = treemapEngine.toggleLive();
      if (active) {
        $(this).html('<span class="live-dot"></span> LIVE').removeClass('crayon-red-soft').addClass('crayon-green-soft');
        $('#live-status-indicator').html('<i class="bi bi-broadcast mr-1"></i> MERCADO EN VIVO').removeClass('crayon-red-soft').addClass('crayon-green-soft');
      } else {
        $(this).html('<i class="bi bi-pause-fill"></i> PAUSADO').removeClass('crayon-green-soft').addClass('crayon-red-soft');
        $('#live-status-indicator').html('<i class="bi bi-pause-circle mr-1"></i> FEED EN PAUSA').removeClass('crayon-green-soft').addClass('crayon-red-soft');
      }
    });

    // 3. Clic en cualquier bloque del Treemap en Vivo grafica el activo en el panel central
    $(document).on('click', '#live-treemap-container .tm-item', function() {
      const asset = $(this).data('asset');
      const weight = $(this).data('weight');
      const seed = asset.length * 0.55 + Math.random();

      $('#chart-main-symbol').text(asset.toUpperCase());
      spxChart.render(asset.toUpperCase(), seed);
      UIController.showAlert(`Gráfico sincronizado en vivo con ${asset} (Peso actual en portafolio: ${weight})`, 'info');
    });

    // 4. Calculadora de Lotaje y Riesgo (Subpágina Análisis)
    $('#btn-run-calc').on('click', function() {
      const cap = parseFloat($('#calc-capital').val()) || 15400;
      const riskPct = parseFloat($('#calc-risk-pct').val()) || 1;
      const slPips = parseFloat($('#calc-sl-pips').val()) || 20;

      if (cap <= 0 || riskPct <= 0 || riskPct > 25 || slPips <= 0) {
        UIController.showAlert('Protección de calculadora: Ingresa un porcentaje de riesgo entre 0.1% y 25%.', 'danger');
        return;
      }

      const riskUsd = cap * (riskPct / 100);
      const recommendedLots = (riskUsd / (slPips * 10)).toFixed(2);
      $('#calc-result-box').html(`
        <div>Riesgo Monetario: <strong>$${riskUsd.toFixed(2)} USD</strong> (${riskPct}%)</div>
        <div class="h5 m-0 font-weight-bold mt-1">Lotaje Recomendado: ${recommendedLots} Lotes</div>
      `);
    });

    // 5. Checklist y Bloc de Notas (Subpágina Notas)
    $('.playbook-check').on('change', function() {
      const total = $('.playbook-check').length;
      const checked = $('.playbook-check:checked').length;
      const pct = Math.round((checked / total) * 100);
      $('#playbook-readiness').text(`Nivel de Confirmación del Setup: ${pct}% (${checked}/${total} reglas cumplidas)`);
    });

    const savedNotes = localStorage.getItem('smt_trader_notes');
    if (savedNotes) $('#trader-notes-area').val(savedNotes);

    $('#btn-save-notes').on('click', function() {
      const cleanNote = SecurityGuard.sanitize($('#trader-notes-area').val());
      localStorage.setItem('smt_trader_notes', cleanNote);
      $('#notes-save-status').text('¡Nota guardada y sanitizada correctamente!');
      UIController.showAlert('Notas operativas guardadas en el navegador.', 'success');
    });

    // 6. Ajustes del Sistema (Subpágina Ajustes)
    $('#btn-save-settings').on('click', function() {
      const pLimit = parseFloat($('#setting-profit-limit').val()) || 50.21;
      const lLimit = parseFloat($('#setting-loss-limit').val()) || -75.00;
      $('#label-profit-limit').text(pLimit.toFixed(2));
      $('#label-loss-limit').text(lLimit.toFixed(2));
      $('#footer-loss-limit').text(lLimit.toFixed(2));
      UIController.showAlert('Límites de Risk Management actualizados en el Panel Central.', 'success');
    });

    $('#btn-export-json').on('click', function() {
      const dataStr = 'data:text/json;charset=utf-8,' + encodeURIComponent(JSON.stringify(journal.trades, null, 2));
      const dlAnchor = document.createElement('a');
      dlAnchor.setAttribute('href', dataStr);
      dlAnchor.setAttribute('download', 'smart_money_journal.json');
      document.body.appendChild(dlAnchor);
      dlAnchor.click();
      dlAnchor.remove();
    });

    $('#btn-reset-demo').on('click', function() {
      localStorage.removeItem(journal.storageKey);
      journal.trades = journal.getDefaultTrades();
      journal.render();
      UIController.showAlert('Datos restaurados a los valores originales del prototipo.', 'success');
    });

    // 7. Eventos del Panel Central (Donut, Risk Profile, OHLC, Fechas y Modal)
    $('.donut-seg, .allocation-legend li').on('mouseenter', function() {
      const label = $(this).data('label') || $(this).data('alloc');
      if (label) $('#donut-info').html(`<strong>${SecurityGuard.sanitize(label)}</strong>`);
    }).on('mouseleave', function() {
      $('#donut-info').html(`<strong>%</strong><span>ALLOC</span>`);
    });

    $('#risk-profile-card').on('click', function() {
      const current = $('#risk-level-text').text().trim();
      if (current === 'LOW') {
        $('#risk-level-text').text('MODERATE').removeClass('text-success text-danger').addClass('text-warning');
        $('#shield-path').attr('fill', '#ffd166');
      } else if (current === 'MODERATE') {
        $('#risk-level-text').text('HIGH').removeClass('text-success text-warning').addClass('text-danger');
        $('#shield-path').attr('fill', '#f28482');
      } else {
        $('#risk-level-text').text('LOW').removeClass('text-warning text-danger').addClass('text-success');
        $('#shield-path').attr('fill', '#80ed99');
      }
    });

    $(document).on('mouseenter', '.interactive-candle', function() {
      const o = $(this).data('open'), h = $(this).data('high'), l = $(this).data('low'), c = $(this).data('close');
      const diff = (((c - o) / o) * 100).toFixed(2);
      const sign = diff >= 0 ? '+' : '';
      $('#chart-ohlc-label').text(`O:${o} H:${h} L:${l} C:${c} (${sign}${diff}%)`);
    });

    $('#tabla-journal thead th:first-child').css('cursor', 'pointer').on('click', function() {
      journal.toggleSortByDate();
    });

    $('#journal-tbody').on('click', 'tr', function(e) {
      if ($(e.target).closest('.btn-del-trade').length) return;
      const pair = $(this).data('pair');
      if (pair) {
        $('#chart-main-symbol').text(pair);
        spxChart.render(pair, pair.charCodeAt(0) * 0.15);
      }
    });

    $('#date-start, #date-end').on('change', function() {
      const start = $('#date-start').val(), end = $('#date-end').val();
      const validation = SecurityGuard.validateDateRange(start, end);
      if (!validation.valid) {
        UIController.showAlert(validation.msg, 'danger');
      } else {
        journal.render({ start, end });
        UIController.showAlert(`Filtro de fechas aplicado (${start} a ${end}).`, 'success');
      }
    });

    $('#form-nueva-operacion').on('submit', function(e) {
      e.preventDefault();
      const rawTrade = {
        date: $('#input-date').val(),
        pair: $('#input-pair').val(),
        setup: $('#input-setup').val(),
        lot: parseFloat($('#input-lot').val()),
        result: parseFloat($('#input-result').val())
      };

      const res = journal.addTrade(rawTrade);
      if (!res.valid) {
        $('#modal-error-msg').text(res.msg).removeClass('d-none');
        return;
      }

      $('#modal-error-msg').addClass('d-none');
      $('#modalAgregarOperacion').modal('hide');
      $('#form-nueva-operacion')[0].reset();
      $('#input-lot').val('0.50');
      UIController.showAlert('Operación registrada: Treemap en vivo, KPIs y bitácora actualizados.', 'success');
    });

    $('#journal-tbody').on('click', '.btn-del-trade', function(e) {
      e.stopPropagation();
      journal.deleteTrade(Number($(this).data('id')));
    });
  }
}

// Inicialización general
jQuery(document).ready(function() {
  const spxChart = new SPXChartRenderer('spx-svg-canvas');
  spxChart.render();

  const treemapEngine = new LiveTreemapEngine('live-treemap-container');
  treemapEngine.render();
  treemapEngine.startLiveFeed();

  const journal = new TradingJournalManager(treemapEngine);
  journal.render();

  UIController.init(journal, spxChart, treemapEngine);
});