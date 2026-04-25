
let SelectedGroups = new Map();

let mostPostSelectedGroups = new Map();
let filtered_HourlyMetrics = new Map();

let filtered_mostPostSelectedGroups = Array();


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
    const metricButtons = document.querySelectorAll('.metric-btn');

    metricButtons.forEach(button => {
        button.classList.remove('active');
    });
    button.classList.add('active');
    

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

    const colors = getDistinctColors(series.length);    
    // CreateStaked_linear_chart(series, colors);

    let minDate = new Date(Math.min(...series.flatMap(s => s.data.map(d => new Date(d.x)))));
    let maxDate = new Date(Math.max(...series.flatMap(s => s.data.map(d => new Date(d.x)))));

    const diffDays = (maxDate - minDate) / (1000 * 60 * 60 * 24);
    let mode = diffDays <= 7 ? 'daily' : 'weekly';

    CreateStaked_linear_chart(series, colors);
    renderTables(minDate, maxDate, mode);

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
                    let mode = diffDays <= 7 ? 'daily' : 'weekly';                    
                    
                    renderTables(minDate, maxDate, mode); 

                    // console.log(`Таблица для диапазона ${minDate.toDateString()} - ${maxDate.toDateString()} (${mode})`);
                    //раскомментить как будет доделано
                    // renderTables(mode, minDate, maxDate); 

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
        // legend: { 
        //     position: 'top', 
        //     useSeriesColors: true, // Использовать цвета серий для текста
        //     markers: { fillColors: colors } // Убедитесь, что маркеры также соответствуют
        // },
        legend: {
           position: 'top',
            useSeriesColors: false,
            formatter: function(seriesName, opts) {
                // Получаем цвет серии по индексу
                const color = colors[opts.seriesIndex];
                return `<span style="color: ${color};">${seriesName}</span>`;
            }
        },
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

function renderTables(minDate, maxDate, mode) {
    const container = document.querySelector('.table-container');
    container.innerHTML = '';
    
    
    filtered_HourlyMetrics.forEach((data,name) => {
        groupId = data['group_id'] ?? null;
        
        const minDateStr = minDate.toISOString().split('T')[0];
        const maxDateStr = maxDate.toISOString().split('T')[0];

        const filteredData = {};

        for (const date in data) {
            if (data.hasOwnProperty(date) && date >= minDateStr && date <= maxDateStr) {
                filteredData[date] = data[date];
            }
        }
        
        const tableWrapper = document.createElement('div');
        tableWrapper.classList.add('table-wrapper');
        tableWrapper.style.marginBottom = '30px';

        const title = document.createElement('h3');
        title.textContent = `Группа: ${name}`;
        title.style.textAlign = 'center';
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

        // console.log(filteredData);
        const columns = initColumns(minDate, maxDate, mode);
        const rows = initRows(filteredData, minDate, maxDate, mode);
        // console.log(rows);

        new Tabulator(`#${tableDiv.id}`, {
            layout: "fitColumns",
            data: rows,
            columns: columns,
            autoResize: true,
            // height: "400px"
        });    
        
        setTimeout(() => {
            const rowHeight = 28; 
            const headerHeight = 50; 
            const tableElement = document.querySelector(`#${tableDiv.id} .tabulator`);
            if (tableElement) {
                const tableHeight = rowHeight * rows.length + headerHeight;
                tableElement.style.height = `${tableHeight}px`;
                table.setHeight(`${tableHeight}px`);
            }
        }, 100);
    });

}

function initColumns (minDate, maxDate, mode) {
    if (table) {
        table.destroy();
    }

    let columns = [
        { title: "час", field: "hour", headerHozAlign:"center", headerWordWrap:true, vertAlign:"center", hozAlign:"center", frozen: true, width: 90 },
    ];
    

    if (mode === 'daily') {
        const current = new Date(minDate);
        while (current <= maxDate) {
            const dayName = current.toLocaleString('ru-RU', { weekday: 'short' }); 
            const dayLabel = `${dayName.charAt(0).toUpperCase() + dayName.slice(1)} <br> (${current.toLocaleDateString()})`;
            const weekKey = current.toISOString().split('T')[0]; // формат YYYY-MM-DD
            columns.push({
                title: dayLabel,
                field: weekKey, 
                hozAlign: "center",
                headerHozAlign: "center",
                headerWordWrap: true,
                // formatter: "money",
                formatter: customFormatter,
                // formatterParams: { precision: 0 }
            });

            current.setDate(current.getDate() + 1);
        }
    }
    else {
        let start = new Date(minDate);
        let i = 1;
        while (start < maxDate) {
            const end = new Date(start);
            end.setDate(end.getDate() + 6); 

            // const label = `${start.toLocaleDateString()}–${end.toLocaleDateString()}`;
            const label = `${start.toLocaleDateString()}<br>${end.toLocaleDateString()}`;

            columns.push({
                title: label,
                field: `week_${i}`,
                hozAlign: "center",
                headerHozAlign: "center",
                headerWordWrap: true,
                // formatter: "money",
                formatter: customFormatter,
                // formatterParams: { precision: 0 }
            });

            start.setDate(start.getDate() + 7);
            i++;
        }
    }   
    return columns
}

function initRows (filteredData, minDate, maxDate, mode) {
    
    const hoursData = Array.from({ length: 24 }, (_, i) => ({ hour: i }));
    
    if (mode === 'daily') {
        const current = new Date(minDate);
        while (current <= maxDate) {
            const dateKey = current.toISOString().split('T')[0];
            const data = filteredData[dateKey];
            
            // console.log(current);
            if (data) {
                for (const hour in data) {

                    if (data.hasOwnProperty(hour)) {
                        const hourIndex = parseInt(hour, 10);
                        if (hoursData[hourIndex]) {
                            // console.log(data[hour][typeMetric]);
                            if (!hoursData[hourIndex][dateKey]) {
                                hoursData[hourIndex][dateKey] = 0;
                            }
                            hoursData[hourIndex][dateKey] += data[hour][typeMetric];
                        }
                    }
                }
            }
            current.setDate(current.getDate() + 1);
        }
    } else if (mode === 'weekly') {
        // Для недельного режима
        let start = new Date(minDate);
        let weekIndex = 1;
        while (start < maxDate) {
            const end = new Date(start);
            end.setDate(end.getDate() + 6);
            const weekKey = `week_${weekIndex}`;

            const current = new Date(start);
            while (current <= end && current <= maxDate) {
                const dateKey = current.toISOString().split('T')[0];
                const date = filteredData[dateKey];
                if (date) {
                    for (const hour in date) {
                        if (date.hasOwnProperty(hour)) {
                            const hourIndex = parseInt(hour, 10);
                            if (hoursData[hourIndex]) {
                                if (!hoursData[hourIndex][weekKey]) {
                                    hoursData[hourIndex][weekKey] = 0;
                                }
                                hoursData[hourIndex][weekKey] += date[hour][typeMetric];
                            }
                        }
                    }
                }
                current.setDate(current.getDate() + 1);
            }
            start.setDate(start.getDate() + 7);
            weekIndex++;
        }
    }

    // Преобразование данных для Tabulator
    const tabulatorData = hoursData.map((hourData, index ) => {
        const row = { hour: hourData.hour + 1 }; // Часы с 1 до 24
        for (const key in hourData) {
            if (hourData.hasOwnProperty(key) && key !== 'hour') {
                row[key] = hourData[key];
                if (index > 0) {
                   const previousKeyValue = hoursData[index - 1][key];
                    row['previous_' + key] = previousKeyValue;
                }
            }
        }
        return row;
    });

    return tabulatorData;
}


function customFormatter(cell) {
    const value = cell.getValue();
    const previousValue = cell.getRow().getData()['previous_' + cell.getField()];

    if (previousValue === undefined) {
        return value;
    }

    const percentageChange = ((value - previousValue) / previousValue) * 100;
    const color = percentageChange >= 0 ? 'green' : 'red';
    const position = percentageChange >= 0 ? '+' : '-';
    return `
        <div style="display: flex; justify-content: center; align-items: center;">
            <span style="color: black;">${value}</span>
            <span style="color: ${color}; font-size: 0.8em; margin-left: 5px;">
                ${position}${ Math.abs(percentageChange.toFixed(2))}%
            </span>
        </div>
    `;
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
