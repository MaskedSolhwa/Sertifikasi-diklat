@extends('layouts.app')

@section('title', 'Kalender Sertifikasi')
@section('page-title', 'Kalender Sertifikasi')
@section('breadcrumb', 'Manajemen → Kalender')

@push('styles')
<style>
    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 4px;
    }
    .cal-header { text-align:center; padding:10px 0; font-size:0.75rem; font-weight:700; color:var(--gray-500); text-transform:uppercase; letter-spacing:0.08em; }
    .cal-day {
        min-height: 80px;
        border-radius: 8px;
        background: white;
        border: 1px solid var(--gray-200);
        padding: 6px;
        cursor: pointer;
        transition: all 0.15s;
        position: relative;
    }
    .cal-day:hover { background: var(--gray-50); border-color: var(--green-500); }
    .cal-day.today { border-color: var(--green-600); background: var(--green-100); }
    .cal-day.other-month { opacity: 0.4; }
    .cal-day.has-events { cursor: pointer; }
    .cal-day-num { font-size:0.82rem; font-weight:700; color:var(--gray-700); margin-bottom:4px; }
    .cal-day.today .cal-day-num { color: var(--green-700); }
    .cal-event-dot {
        display: inline-block;
        width: 7px; height: 7px;
        border-radius: 50%;
        margin: 1px;
    }
    .cal-event-dot.aman       { background: var(--green-500); }
    .cal-event-dot.peringatan { background: var(--gold); }
    .cal-event-dot.mendesak   { background: var(--orange); }
    .cal-event-dot.kadaluarsa { background: #dc2626; }
    .cal-event-label {
        font-size: 0.65rem;
        padding: 2px 5px;
        border-radius: 4px;
        font-weight: 700;
        display: block;
        margin-top: 2px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .cal-event-label.mendesak   { background: #fff3e0; color: #c2410c; }
    .cal-event-label.kadaluarsa { background: #fef2f2; color: #dc2626; }
    .cal-event-label.peringatan { background: #fef9c3; color: #a16207; }

    .nav-month-btn {
        background: white;
        border: 1px solid var(--gray-200);
        width: 36px; height: 36px;
        border-radius: 8px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        transition: all 0.15s;
        color: var(--gray-700);
    }
    .nav-month-btn:hover { background: var(--green-100); border-color: var(--green-400); color: var(--green-700); }
</style>
@endpush

@section('content')

<div style="display:grid; grid-template-columns:1fr 340px; gap:20px; align-items:start;">

    <!-- CALENDAR MAIN -->
    <div class="card">
        <div class="card-header">
            <div style="display:flex; align-items:center; gap:12px;">
                <button class="nav-month-btn" onclick="changeMonth(-1)">◀</button>
                <div style="font-size:1.1rem; font-weight:700; color:var(--gray-900); min-width:180px; text-align:center;" id="monthLabel"></div>
                <button class="nav-month-btn" onclick="changeMonth(1)">▶</button>
            </div>
            <button class="btn btn-sm btn-secondary" onclick="goToday()">Hari Ini</button>
        </div>
        <div style="padding:16px;">
            <div class="calendar-grid" id="calGrid">
                <!-- Headers -->
                @foreach(['Min','Sen','Sel','Rab','Kam','Jum','Sab'] as $day)
                    <div class="cal-header">{{ $day }}</div>
                @endforeach
                <!-- Days filled by JS -->
            </div>
        </div>
    </div>

    <!-- SIDE PANEL -->
    <div style="display:flex;flex-direction:column;gap:16px;">
        <!-- SELECTED DATE DETAIL -->
        <div class="card">
            <div class="card-header">
                <div class="card-title" id="selectedDateTitle">📅 Pilih Tanggal</div>
            </div>
            <div class="card-body" id="dateDetail" style="padding:16px;">
                <div class="empty-state" style="padding:30px 10px;">
                    <div class="empty-state-icon">📅</div>
                    <div class="empty-state-desc">Klik tanggal pada kalender untuk melihat detail</div>
                </div>
            </div>
        </div>

        <!-- MONTHLY RECAP -->
        <div class="card">
            <div class="card-header">
                <div class="card-title">📋 Rekap Bulan Ini</div>
            </div>
            <div class="card-body" id="monthRecap" style="padding:14px;">
                <div style="text-align:center;color:var(--gray-400);font-size:0.84rem;">Memuat...</div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
let currentYear  = new Date().getFullYear();
let currentMonth = new Date().getMonth(); // 0-indexed
let calEvents    = {};

const MONTH_NAMES = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

async function loadEvents() {
    try {
        const res = await fetch(`/kalender/data?year=${currentYear}&month=${currentMonth+1}`);
        calEvents = await res.json();
    } catch(e) {
        calEvents = {};
    }
    renderCalendar();
    renderMonthRecap();
}

function renderCalendar() {
    document.getElementById('monthLabel').textContent = `${MONTH_NAMES[currentMonth]} ${currentYear}`;
    const grid = document.getElementById('calGrid');

    // Remove old day cells (keep 7 headers)
    const cells = grid.querySelectorAll('.cal-day');
    cells.forEach(c => c.remove());

    const firstDay = new Date(currentYear, currentMonth, 1).getDay();
    const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
    const daysInPrev  = new Date(currentYear, currentMonth, 0).getDate();
    const today = new Date();

    // Previous month padding
    for (let i = firstDay - 1; i >= 0; i--) {
        const d = daysInPrev - i;
        grid.appendChild(makeCell(d, 'other-month', null, currentYear, currentMonth - 1));
    }

    // Current month
    for (let d = 1; d <= daysInMonth; d++) {
        const dateStr = `${currentYear}-${String(currentMonth+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
        const isToday = (d === today.getDate() && currentMonth === today.getMonth() && currentYear === today.getFullYear());
        const events  = calEvents[dateStr] || [];
        grid.appendChild(makeCell(d, isToday ? 'today' : '', events, currentYear, currentMonth, dateStr));
    }

    // Next month padding
    const totalCells = firstDay + daysInMonth;
    const remaining  = totalCells % 7 === 0 ? 0 : 7 - (totalCells % 7);
    for (let d = 1; d <= remaining; d++) {
        grid.appendChild(makeCell(d, 'other-month', null, currentYear, currentMonth + 1));
    }
}

function makeCell(day, extraClass, events, y, m, dateStr) {
    const cell = document.createElement('div');
    cell.className = `cal-day ${extraClass} ${events && events.length > 0 ? 'has-events' : ''}`;

    let inner = `<div class="cal-day-num">${day}</div>`;

    if (events && events.length > 0) {
        const shown = events.slice(0, 2);
        shown.forEach(ev => {
            inner += `<span class="cal-event-label ${ev.status}">${ev.name.substring(0,14)}${ev.name.length>14?'...':''}</span>`;
        });
        if (events.length > 2) {
            inner += `<span style="font-size:0.65rem;color:var(--gray-400);">+${events.length-2} lainnya</span>`;
        }
    }

    cell.innerHTML = inner;
    if (dateStr) cell.onclick = () => showDateDetail(dateStr, events);
    return cell;
}

function showDateDetail(dateStr, events) {
    const [y, m, d] = dateStr.split('-');
    const label = `${parseInt(d)} ${MONTH_NAMES[parseInt(m)-1]} ${y}`;
    document.getElementById('selectedDateTitle').textContent = `📅 ${label}`;

    const container = document.getElementById('dateDetail');
    if (!events || events.length === 0) {
        container.innerHTML = `<div class="empty-state" style="padding:20px 10px;"><div class="empty-state-icon">✅</div><div class="empty-state-desc">Tidak ada kadaluarsa pada hari ini.</div></div>`;
        return;
    }

    container.innerHTML = events.map(ev => `
        <div style="padding:10px 12px;background:var(--gray-50);border-radius:8px;margin-bottom:8px;border-left:3px solid ${statusColor(ev.status)};">
            <div style="font-size:0.86rem;font-weight:700;color:var(--gray-900);">${ev.user_name}</div>
            <div style="font-size:0.78rem;color:var(--gray-500);">${ev.department}</div>
            <div style="font-size:0.82rem;color:var(--gray-700);margin-top:2px;">${ev.name}</div>
            <span class="badge badge-${ev.status}" style="margin-top:4px;">${ev.status}</span>
        </div>
    `).join('');
}

function statusColor(s) {
    return { aman:'#2e8b57', peringatan:'#f0b429', mendesak:'#e05c1a', kadaluarsa:'#dc2626' }[s] || '#ccc';
}

function renderMonthRecap() {
    const container = document.getElementById('monthRecap');
    const allEvents = Object.values(calEvents).flat();

    if (allEvents.length === 0) {
        container.innerHTML = '<div style="color:var(--gray-400);font-size:0.84rem;text-align:center;">Tidak ada kadaluarsa bulan ini.</div>';
        return;
    }

    const counts = { kadaluarsa:0, mendesak:0, peringatan:0, aman:0 };
    allEvents.forEach(ev => counts[ev.status] = (counts[ev.status]||0)+1);

    container.innerHTML = `
        ${counts.kadaluarsa > 0 ? `<div style="display:flex;justify-content:space-between;padding:8px 10px;background:#fef2f2;border-radius:8px;margin-bottom:6px;"><span style="font-size:0.83rem;font-weight:600;color:#dc2626;">💀 Kadaluarsa</span><span style="font-weight:800;color:#dc2626;">${counts.kadaluarsa}</span></div>` : ''}
        ${counts.mendesak > 0 ? `<div style="display:flex;justify-content:space-between;padding:8px 10px;background:#fff3e0;border-radius:8px;margin-bottom:6px;"><span style="font-size:0.83rem;font-weight:600;color:#c2410c;">🔥 Mendesak</span><span style="font-weight:800;color:#c2410c;">${counts.mendesak}</span></div>` : ''}
        ${counts.peringatan > 0 ? `<div style="display:flex;justify-content:space-between;padding:8px 10px;background:#fef9c3;border-radius:8px;margin-bottom:6px;"><span style="font-size:0.83rem;font-weight:600;color:#a16207;">⚡ Peringatan</span><span style="font-weight:800;color:#a16207;">${counts.peringatan}</span></div>` : ''}
        <div style="font-size:0.78rem;color:var(--gray-400);margin-top:8px;">Total ${allEvents.length} sertifikasi bulan ${MONTH_NAMES[currentMonth]}</div>
    `;
}

function changeMonth(dir) {
    currentMonth += dir;
    if (currentMonth > 11) { currentMonth = 0; currentYear++; }
    if (currentMonth < 0)  { currentMonth = 11; currentYear--; }
    loadEvents();
}

function goToday() {
    currentYear  = new Date().getFullYear();
    currentMonth = new Date().getMonth();
    loadEvents();
}

loadEvents();
</script>
@endpush
