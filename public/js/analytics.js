
let SelectedGroups = new Map();

let mostPostSelectedGroups = new Map();
let filtered_mostPostSelectedGroups = Array();
let filtered_HourlyMetrics = new Map();

let chart = null; 
let table = null;
let typeMetric = null;

function getDistinctColors(count) {
  const colors = [];
  const saturation = 70;
  const lightness = 50;
  for (let i = 0; i < count; i++) {
    const hue = Math.floor((360 / count) * i);
    colors.push(`hsl(${hue}, ${saturation}%, ${lightness}%)`);
  }
  return colors;
}


document.addEventListener('DOMContentLoaded', function () {
    // Обработчики для кнопок групп
    document.querySelectorAll('.group-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            toggleActive(this);
        });
    });

});


function toggleActive(button) {
    const btnValue = button.getAttribute('value');

    if (button.classList.contains("active")) {
        button.classList.remove('active');
        SelectedGroups.delete(btnValue);
        mostPostSelectedGroups.delete(btnValue);
        filtered_HourlyMetrics.delete(btnValue);
        // filtered_postsMetrics_HourContext.delete(btnValue);
    } else {
        button.classList.add('active');
        SelectedGroups.set(btnValue, groups[btnValue]);
        
        filtered_HourlyMetrics.set(btnValue, HourlyMetrics[btnValue]);
        // filtered_postsMetrics_HourContext.set(btnValue, postsMetrics_HourContext[btnValue]);
    }
    
    // console.log([...SelectedGroups.entries()]);
    if (SelectedGroups.size === 0 && chart) {
        chart.destroy();
        chart = null;
        return;
    }
}

window.get_metrics = function get_metrics(button) {
    typeMetric = button.value;

    const series = [...SelectedGroups.entries()].map(([group, records]) => ({
        name: group,
        data: Object.entries(records).map(([date, metrics]) => ({
            x: date,
            y: metrics[typeMetric] ?? 0
        }))
    }));

    if (SelectedGroups.size === 0 && chart) {
        chart.destroy();
        chart = null;
        return;
    }

    filtered_mostPostSelectedGroups = [...mostPostSelectedGroups.entries()].map(([groupName, metrics]) => ({
        name: groupName,
        data: Object.fromEntries(
            Object.entries(metrics[typeMetric]).map(([date, metrics]) => [date, metrics])
        )
    }));
    
    const colors = getDistinctColors(series.length);    
    CreateStaked_linear_chart(series, colors);

    // вызов функции инициализации таблицы
    // вызов функции заполнения таблицы

}

function CreateStaked_linear_chart (series, colors) {
    var options = {
        series: series,
        chart: {
            type: 'area',
            height: 350,
            "animations": { enabled: true, easing: 'easeinout', speed: 400 },
            toolbar: {
                show: false // убираем меню справа сверху
            },
            zoom: {
                enabled: true,
                type: 'x', // масштабирование по оси X
                autoScaleYaxis: true
            },
            events: {
                zoomed: function(chartContext, { xaxis, yaxis }) {
                    const minDate = new Date(xaxis.min);
                    const maxDate = new Date(xaxis.max);
                    
                    const diffDays = (maxDate - minDate) / (1000 * 60 * 60 * 24);
                    let mode = diffDays <= 7 ? 'daily' : diffDays <= 31 ? 'weekly' : 'monthly';                    
                    console.log(`Таблица для диапазона ${minDate.toDateString()} - ${maxDate.toDateString()} (${mode})`);
                    
                    //раскомментить как будет доделано
                    renderTables(mode, minDate, maxDate); 

                }
            }
        },
        xaxis: {
            type: 'datetime',
            labels: {
                datetimeUTC: false,
                format: 'dd MMM'
            },
            axisBorder: {
            show: false
            },
            axisTicks: {
            show: false
            }
        },
        yaxis: {
            labels: {
                formatter: val => val.toFixed(1)
            },
            min: 0
        },
        colors: colors,
        stroke: {
            width: 2, // толщина линии
            curve: 'smooth'
        },
        markers: {
            size: 4,
            hover: {
                size: 5, //  радиус точки при наведении
            }
        },
        fill: {
            type: 'gradient',
            gradient: {
            shadeIntensity: 1,
            opacityFrom: 0.7,
            opacityTo: 0.1,
            stops: [0, 100],
            }
        },
        grid: {
            borderColor: '#eee',
            strokeDashArray: 3
        },
        dataLabels: {
            enabled: false
        },
        legend: { position: 'top' },
        tooltip: {
            x: { format: 'dd MMM' }
        }
    };

    if (chart) {
        chart.updateSeries(series);
    } else {
        chart = new ApexCharts(document.querySelector("#staked_linear_chart"), options);
        chart.render();
    }
}

function renderTables(mode, minDate, maxDate) {
    const container = document.querySelector('.table-container');
    container.innerHTML = '';
    
    filtered_HourlyMetrics.forEach((data,name) => {
        groupId = data['group_id'] ?? null;
        nowMetrics = data[typeMetric] ?? {};
    
        const tableWrapper = document.createElement('div');
        tableWrapper.classList.add('table-wrapper');
        tableWrapper.style.marginBottom = '30px';

        const title = document.createElement('h3');
        title.textContent = `Группа: ${name}`;
        title.style.marginBottom = '10px';
        title.style.fontSize = '18px';
        title.style.fontWeight = '600';

        const tableDiv = document.createElement('div');
        tableDiv.id = `table-${groupId}`;   
        tableDiv.style.border = '1px solid #ddd';
        tableDiv.style.borderRadius = '8px';

        tableWrapper.appendChild(title);
        tableWrapper.appendChild(tableDiv);
        container.appendChild(tableWrapper);
        console.log(nowMetrics);

        initTableForGroup(`#${tableDiv.id}`, nowMetrics, minDate, maxDate, mode);
    }); 
}


function initTableForGroup (selector, nowMetrics, minDate, maxDate, mode) {
    if (table) {
        table.destroy();
    }
    let columns = [
        { title: "Группа", field: "group", frozen: true, width: 180 },
    ];
    // if (mode === 'daily') {
        const current = new Date(minDate);
        while (current <= maxDate) {
            const dayName = current.toLocaleString('ru-RU', { weekday: 'short' }); 
            const dayLabel = `${dayName.charAt(0).toUpperCase() + dayName.slice(1)} (${current.toLocaleDateString()})`;

            columns.push({
                title: dayLabel,
                field: current.toISOString().split('T')[0], // формат YYYY-MM-DD
                hozAlign: "center",
                formatter: "money",
                formatterParams: { precision: 0 }
        });

        current.setDate(current.getDate() + 1);
        }
    // }
    // else if (mode === 'weekly') {
    //     let start = new Date(minDate);
    //     let i = 1;
    //     while (start < maxDate) {
    //         const end = new Date(start);
    //         end.setDate(end.getDate() + 6); 

    //         const label = `Неделя ${i} (${start.toLocaleDateString()}–${end.toLocaleDateString()})`;

    //         columns.push({
    //             title: label,
    //             field: `week_${i}`,
    //             hozAlign: "center",
    //             formatter: "money",
    //             formatterParams: { precision: 0 }
    //         });

    //         start.setDate(start.getDate() + 7);
    //         i++;
    //     }
    // }
    // else if (mode === 'monthly') {
    //     let current = new Date(minDate);
    //     current.setDate(1); // начало месяца

    //     while (current <= maxDate) {
    //     const monthName = current.toLocaleString('ru-RU', { month: 'long' });
    //     const monthStart = new Date(current);
    //     const monthEnd = new Date(current.getFullYear(), current.getMonth() + 1, 0);

    //     const label = `${monthName.charAt(0).toUpperCase() + monthName.slice(1)} (${monthStart.toLocaleDateString()}–${monthEnd.toLocaleDateString()})`;

    //     columns.push({
    //         title: label,
    //         field: monthName.toLowerCase(),
    //         hozAlign: "center",
    //         formatter: "money",
    //         formatterParams: { precision: 0 }
    //     });

    //     current.setMonth(current.getMonth() + 1);
    //     }
    // }
    
    const data = Object.entries(nowMetrics).map(([date,value]) => ({
        date,
        value,
    }));
    
    new Tabulator(selector, {
        layout: "fitDataStretch",
        data: data,
        columns: columns,
        height: "400px"
    });    
}

function TESTinitTableForGroup(selector, nowMetrics, minDate, maxDate, mode) {
    // normalize inputs
    minDate = (minDate instanceof Date) ? new Date(minDate.getTime()) : new Date(minDate);
    maxDate = (maxDate instanceof Date) ? new Date(maxDate.getTime()) : new Date(maxDate);
    // set to day bounds
    minDate.setHours(0,0,0,0);
    maxDate.setHours(23,59,59,999);

    // destroy existing table if any (use map if multiple tables)
    if (window._tabulatorTables == null) window._tabulatorTables = new Map();
    if (window._tabulatorTables.has(selector)) {
        try { window._tabulatorTables.get(selector).destroy(); } catch(e) {}
        window._tabulatorTables.delete(selector);
    }

    // 1) build hours rows (00:00 .. 23:00)
    const hours = Array.from({ length: 24 }, (_, i) => ({ hour: String(i).padStart(2,'0') + ':00' }));

    // 2) build periodKeys array (ordered) and labels based on mode using minDate..maxDate
    const periodKeys = []; // array of { key, label, start, end }
    if (mode === 'daily') {
        const cur = new Date(minDate.getTime());
        while (cur <= maxDate) {
            const key = cur.toISOString().split('T')[0]; // YYYY-MM-DD
            const weekday = cur.toLocaleString('ru-RU', { weekday: 'short' });
            const label = `${weekday.charAt(0).toUpperCase() + weekday.slice(1)} ${cur.toLocaleDateString('ru-RU')}`;
            periodKeys.push({ key, label, start: new Date(cur.getTime()), end: new Date(cur.getTime()) });
            cur.setDate(cur.getDate() + 1);
        }
    } else if (mode === 'weekly') {
        // week starts Monday
        const oneDay = 24*60*60*1000;
        // find monday on/before minDate
        const start = new Date(minDate.getTime());
        const day = start.getDay(); // 0..6 (Sun..Sat)
        const offsetToMonday = (day === 0) ? -6 : (1 - day); // if Sun => -6, else 1-day
        start.setDate(start.getDate() + offsetToMonday);
        let curStart = new Date(start.getTime());
        while (curStart <= maxDate) {
            const curEnd = new Date(curStart.getTime());
            curEnd.setDate(curEnd.getDate() + 6);
            const key = 'week_' + curStart.toISOString().split('T')[0];
            const label = `Нед. ${curStart.toLocaleDateString('ru-RU')}–${curEnd.toLocaleDateString('ru-RU')}`;
            periodKeys.push({ key, label, start: new Date(curStart.getTime()), end: new Date(curEnd.getTime()) });
            curStart.setDate(curStart.getDate() + 7);
        }
    } else { // monthly
        const cur = new Date(minDate.getFullYear(), minDate.getMonth(), 1);
        while (cur <= maxDate) {
            const monthStart = new Date(cur.getFullYear(), cur.getMonth(), 1);
            const monthEnd = new Date(cur.getFullYear(), cur.getMonth() + 1, 0, 23,59,59,999);
            const key = `${cur.getFullYear()}-${String(cur.getMonth()+1).padStart(2,'0')}`; // YYYY-MM
            const monthName = monthStart.toLocaleString('ru-RU', { month: 'long' });
            const label = `${monthName.charAt(0).toUpperCase() + monthName.slice(1)} ${cur.getFullYear()}`;
            periodKeys.push({ key, label, start: monthStart, end: monthEnd });
            cur.setMonth(cur.getMonth() + 1);
        }
    }

    // 3) prepare columns: first "Час", then one column per period
    const columns = [{ title: "Час", field: "hour", frozen: true, width: 80 }];
    periodKeys.forEach(p => {
        columns.push({
            title: p.label,
            field: p.key,
            hozAlign: "center",
            formatter: "money",
            formatterParams: { precision: 0 }
        });
    });

    // 4) aggregated[hour][periodKey] = sum
    const aggregated = {};
    for (let i=0;i<24;i++){
        const hk = String(i).padStart(2,'0') + ':00';
        aggregated[hk] = {};
        periodKeys.forEach(p => aggregated[hk][p.key] = 0);
    }

    // 5) aggregate only metrics that are inside minDate..maxDate
    for (const [datetimeStr, valueStr] of Object.entries(nowMetrics || {})) {
        const dt = new Date(datetimeStr);
        if (isNaN(dt)) continue;
        if (dt < minDate || dt > maxDate) continue; // <<< IMPORTANT: respect chart range

        const hourKey = String(dt.getHours()).padStart(2,'0') + ':00';
        const value = parseFloat(valueStr) || 0;

        // find which period this dt falls into (periodKeys are ranges)
        for (const p of periodKeys) {
            if (dt >= p.start && dt <= p.end) {
                aggregated[hourKey][p.key] = (aggregated[hourKey][p.key] || 0) + value;
                break;
            }
        }
    }

    // 6) build data rows: for each hour produce the columns
    const dataRows = hours.map(h => {
        const row = { hour: h.hour };
        periodKeys.forEach(p => row[p.key] = aggregated[h.hour][p.key] || 0);
        return row;
    });

    // 7) create tabulator and store reference
    const table = new Tabulator(selector, {
        layout: "fitDataStretch",
        data: dataRows,
        columns: columns,
        height: "400px",
        placeholder: "Нет данных для выбранного диапазона",
        movableColumns: false,
        resizableRows: false,
    });
    window._tabulatorTables.set(selector, table);

    // debug
    // console.log('initTableForGroup', selector, mode, periodKeys.map(p=>p.label), dataRows.length);
}


function createMostPopularPosts (minDate, maxDate) {
    const allPoints = chart.w.config.series.flatMap(serie =>
        serie.data
            .filter(p => {
                const date = new Date(p.x);
                return date >= minDate && date <= maxDate;
            })
            .map(p => ({ ...p, group: serie.name }))
    );

    const sorted = allPoints.sort((a, b) => b.y - a.y);

    const top5 = sorted.slice(0, 5);

    console.log("Топ-5 точек за выбранный диапазон:", top5);

}
