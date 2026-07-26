
let SelectedGroups = new Map();

let mostPostSelectedGroups = new Map();
let filtered_HourlyMetrics = new Map();

let filtered_mostPostSelectedGroups = Array();


let chart = null;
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
        mostPostSelectedGroups.set(btnValue, groups[btnValue]);


        filtered_HourlyMetrics.set(btnValue, HourlyMetrics[btnValue]);
        // filtered_postsMetrics_HourContext.set(btnValue, postsMetrics_HourContext[btnValue]);
    }

    // console.log([...SelectedGroups.entries()]);
    console.log(SelectedGroups[0]);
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

// function clearVkWidgets() {
//         clearVkWidgets()

//     const container = document.querySelector('.for_vk_element');
//     if (container) {
//         container.innerHTML = '';
//     }
// }

function CreateStaked_linear_chart(series, colors) {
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
                zoomed: function (chartContext, { xaxis, yaxis }) {
                    const minDate = new Date(xaxis.min);
                    const maxDate = new Date(xaxis.max);

                    const diffDays = (maxDate - minDate) / (1000 * 60 * 60 * 24);
                    let mode = diffDays <= 7 ? 'daily' : 'weekly';

                    renderTables(minDate, maxDate, mode);

                    // console.log(`Таблица для диапазона ${minDate.toDateString()} - ${maxDate.toDateString()} (${mode})`);
                    createMostPopularPosts(minDate, maxDate);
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
            formatter: function (seriesName, opts) {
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
    if (!container) return;

    container.innerHTML = '';

    // Получаем массив названий групп для индикаторов
    const groupNames = Array.from(filtered_HourlyMetrics.keys());

    if (groupNames.length === 0) {
        container.innerHTML = '<div class="alert alert-info">Нет данных для отображения</div>';
        return;
    }

    const carouselId = 'tables-carousel-' + Date.now();

    const carouselWrapper = document.createElement('div');
    carouselWrapper.className = 'carousel slide';
    carouselWrapper.id = carouselId;
    carouselWrapper.setAttribute('data-bs-ride', 'carousel');
    carouselWrapper.setAttribute('data-bs-interval', 'false');

    const inner = document.createElement('div');
    inner.className = 'carousel-inner';

    let index = 0;
    for (const [groupName, data] of filtered_HourlyMetrics.entries()) {
        // Фильтрация данных по диапазону дат
        const minDateStr = minDate.toISOString().split('T')[0];
        const maxDateStr = maxDate.toISOString().split('T')[0];
        const filteredData = {};
        for (const date in data) {
            if (data.hasOwnProperty(date) && date >= minDateStr && date <= maxDateStr) {
                filteredData[date] = data[date];
            }
        }

        // Создаём слайд
        const carouselItem = document.createElement('div');
        carouselItem.className = 'carousel-item';
        if (index === 0) carouselItem.classList.add('active');

        // Добавляем заголовок слайда (название группы)
        const title = document.createElement('h3');
        title.textContent = `Группа: ${groupName}`;
        title.style.textAlign = 'center';
        title.style.marginBottom = '20px';
        title.style.fontSize = '20px';
        title.style.fontWeight = '600';

        // Контейнер для таблицы
        const tableDiv = document.createElement('div');
        const safeName = groupName.replace(/[^a-zA-Z0-9-_]/g, '_');
        const uniqueId = `table-${safeName}-${index}`;
        tableDiv.id = uniqueId;
        tableDiv.style.border = '1px solid #ddd';
        tableDiv.style.borderRadius = '8px';
        tableDiv.style.margin = '0 auto';
        tableDiv.style.width = '100%';

        carouselItem.appendChild(title);
        carouselItem.appendChild(tableDiv);
        inner.appendChild(carouselItem);

        // Инициализируем Tabulator после вставки в DOM (с небольшой задержкой, чтобы элемент появился)
        setTimeout(() => {
            const columns = initColumns(minDate, maxDate, mode);
            const rows = initRows(filteredData, minDate, maxDate, mode);

            const tabulatorInstance = new Tabulator(`#${uniqueId}`, {
                layout: "fitColumns",
                data: rows,
                columns: columns,
                autoResize: true,
            });

            // Настройка высоты таблицы
            setTimeout(() => {
                const rowHeight = 28;
                const headerHeight = 50;
                const tableElement = document.querySelector(`#${uniqueId} .tabulator`);
                if (tableElement) {
                    const tableHeight = rowHeight * rows.length + headerHeight;
                    tabulatorInstance.setHeight(tableHeight);
                }
            }, 100);
        }, 50);

        index++;
    }

    carouselWrapper.appendChild(inner);

    // Создаём внешний контейнер для кнопок и карусели
    const outerContainer = document.createElement('div');
    outerContainer.className = 'd-flex align-items-center gap-2';

    // Левая кнопка
    const leftBtn = document.createElement('button');
    leftBtn.className = 'btn btn-outline-info rounded-circle p-0';
    leftBtn.style.width = '40px';
    leftBtn.style.height = '40px';
    leftBtn.style.fontSize = '24px';
    leftBtn.style.fontWeight = 'bold';
    leftBtn.style.flexShrink = '0';
    leftBtn.innerHTML = '‹';
    leftBtn.setAttribute('aria-label', 'Предыдущая группа');

    // Правая кнопка
    const rightBtn = document.createElement('button');
    rightBtn.className = 'btn btn-outline-info rounded-circle p-0';
    rightBtn.style.width = '40px';
    rightBtn.style.height = '40px';
    rightBtn.style.fontSize = '24px';
    rightBtn.style.fontWeight = 'bold';
    rightBtn.style.flexShrink = '0';
    rightBtn.innerHTML = '›';
    rightBtn.setAttribute('aria-label', 'Следующая группа');

    // Карусель занимает всё оставшееся пространство
    carouselWrapper.classList.add('flex-grow-1');

    outerContainer.appendChild(leftBtn);
    outerContainer.appendChild(carouselWrapper);
    outerContainer.appendChild(rightBtn);
    container.appendChild(outerContainer);

    let carouselInstance = null;
    if (typeof bootstrap !== 'undefined' && bootstrap.Carousel) {
        carouselInstance = new bootstrap.Carousel(carouselWrapper, {
            interval: false,
            ride: false
        });

        // Привязываем кнопки
        leftBtn.addEventListener('click', () => carouselInstance.prev());
        rightBtn.addEventListener('click', () => carouselInstance.next());
    }
}

function initColumns(minDate, maxDate, mode) {
    let columns = [
        { title: "час", field: "hour", headerHozAlign: "center", headerWordWrap: true, vertAlign: "center", hozAlign: "center", frozen: true, width: 90 },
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

function initRows(filteredData, minDate, maxDate, mode) {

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
    const tabulatorData = hoursData.map((hourData, index) => {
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
                ${position}${Math.abs(percentageChange.toFixed(2))}%
            </span>
        </div>
    `;
}


// function createMostPopularPosts(minDate, maxDate) {
//     // 1. Получаем и фильтруем точки
//     const allPoints = chart.w.config.series.flatMap(serie =>
//         serie.data
//             .filter(p => {
//                 const date = new Date(p.x);
//                 return date >= minDate && date <= maxDate;
//             })
//             .map(p => ({ ...p, group: serie.name }))
//     );

//     const sorted = allPoints.sort((a, b) => b.y - a.y);
//     const top5 = sorted.slice(0, 5);

//     console.log("Топ-5 точек за выбранный диапазон:", top5);

//     // 2. Находим контейнер
//     const container = document.querySelector('.for_vk_element');
//     if (!container) return;
//     container.innerHTML = '';

//     if (!top5.length) {
//         container.innerHTML = '<div class="alert alert-info">Нет постов за выбранный период</div>';
//         return;
//     }

//     // 3. Уникальный ID для карусели
//     const carouselId = 'vkPostsCarousel_' + Date.now();

//     const carouselDiv = document.createElement('div');
//     carouselDiv.className = 'carousel slide';
//     carouselDiv.id = carouselId;
//     carouselDiv.setAttribute('data-bs-ride', 'false');

//     const indicatorsDiv = document.createElement('div');
//     indicatorsDiv.className = 'carousel-indicators';

//     const innerDiv = document.createElement('div');
//     innerDiv.className = 'carousel-inner';

//     // 4. Создаём слайды и индикаторы
//     top5.forEach((item, idx) => {
//         // Индикатор
//         const indicator = document.createElement('button');
//         indicator.type = 'button';
//         indicator.setAttribute('data-bs-target', '#' + carouselId);
//         indicator.setAttribute('data-bs-slide-to', idx);
//         if (idx === 0) indicator.classList.add('active');
//         indicator.setAttribute('aria-current', idx === 0 ? 'true' : 'false');
//         indicator.setAttribute('aria-label', 'Slide ' + (idx + 1));
//         indicatorsDiv.appendChild(indicator);

//         // Слайд
//         const slideDiv = document.createElement('div');
//         slideDiv.className = 'carousel-item';
//         if (idx === 0) slideDiv.classList.add('active');

//         const widgetContainer = document.createElement('div');
//         // Используем глобальные переменные MostPosts и typeMetric
//         const postData = MostPosts[item.group][typeMetric][item.x];
//         const parts = postData.vk_post.split('_');
//         const group_id = parts[2];
//         const id_post = parts[3];
//         widgetContainer.id = id_post;
//         widgetContainer.style.margin = '0 auto';
//         widgetContainer.style.width = '480px';

//         slideDiv.appendChild(widgetContainer);
//         innerDiv.appendChild(slideDiv);
//     });

//     // 5. Кнопки управления
//     const prevBtn = document.createElement('button');
//     prevBtn.className = 'carousel-control-prev';
//     prevBtn.type = 'button';
//     prevBtn.setAttribute('data-bs-target', '#' + carouselId);
//     prevBtn.setAttribute('data-bs-slide', 'prev');
//     prevBtn.innerHTML = '<span class="carousel-control-prev-icon" aria-hidden="true"></span><span class="visually-hidden">Previous</span>';

//     const nextBtn = document.createElement('button');
//     nextBtn.className = 'carousel-control-next';
//     nextBtn.type = 'button';
//     nextBtn.setAttribute('data-bs-target', '#' + carouselId);
//     nextBtn.setAttribute('data-bs-slide', 'next');
//     nextBtn.innerHTML = '<span class="carousel-control-next-icon" aria-hidden="true"></span><span class="visually-hidden">Next</span>';

//     // Сборка карусели
//     carouselDiv.appendChild(indicatorsDiv);
//     carouselDiv.appendChild(innerDiv);
//     carouselDiv.appendChild(prevBtn);
//     carouselDiv.appendChild(nextBtn);
//     container.appendChild(carouselDiv);

//     // 6. Инициализация виджетов VK
//     top5.forEach((item) => {
//         const postData = MostPosts[item.group][typeMetric][item.x];
//         const parts = postData.vk_post.split('_');
//         const group_id = parts[2];
//         const id_post = parts[3];
//         VK.Widgets.Post(id_post, group_id, id_post, postData.hash, { width: 480 });
//     });

//     // 7. Активация карусели Bootstrap
//     if (typeof bootstrap !== 'undefined' && bootstrap.Carousel) {
//         new bootstrap.Carousel(carouselDiv, { interval: false });
//     }
// }

function createMostPopularPosts(minDate, maxDate) {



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


    const container = document.querySelector('.for_vk_element');
    if (!container) return;
    container.innerHTML = '';

    if (!top5.length) {
        container.innerHTML = '<div class="alert alert-info">Нет постов за выбранный период</div>';
        return;
    }

    top5.forEach(item => {
        let MostPostMetrics = MostPosts[item.group][typeMetric][item.x]
        let parts = MostPostMetrics.vk_post.split('_');

        let group_id = parts[2];
        let id_post = parts[3];

        const newElement = document.createElement('div');
        newElement.id = id_post;
        newElement.className = 'for_vk_element';

        const container = document.getElementsByClassName('for_vk_element');
        if (container) {
            container[0].appendChild(newElement);
        }

        VK.Widgets.Post(
            id_post,
            group_id,
            id_post,
            MostPostMetrics.hash
            , { width: 480 }
        );
    }
    );


}
