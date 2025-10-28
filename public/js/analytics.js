
var SelectedGroups = new Map();
var mostPostSelectedGroups = new Map();
var filtered_mostPostSelectedGroups = Array();
var chart = null; 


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
    const value = button.getAttribute('value');

    if (button.classList.contains("active")) {
        button.classList.remove('active');
        SelectedGroups.delete(value);
        mostPostSelectedGroups.delete(value);
    } else {
        button.classList.add('active');
        SelectedGroups.set(value, groups[value]);
        mostPostSelectedGroups.set(value, valid_groups_most_posts[value]);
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
                    console.log(yaxis);
                    createMostPopularPosts(minDate, maxDate)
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