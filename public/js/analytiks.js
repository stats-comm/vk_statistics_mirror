// Инициализация массивов
const metricsData = {
    list_likes: {},
    list_cnt_comments: {},
    list_reposts: {},
    list_views: {},
    list_audience_engagement: {},
    list_audience_response: {},
    list_cnt_posts: {},
    list_subscribers: {}
};

const cnt_subscribers_on_cities = [];

var metric;
var old_post_id = "vk_post_-127462529_1200";
// Инициализация счетчиков
let likes = 0;
let cnt_comments = 0;
let reposts = 0;
let views = 0;

let audience_response = 0;
let audience_engagement = 0;

let cnt_posts = 0;
let subscribers = 0;

let sorted_lists = [];

function updateChart(days) {
    if (!sorted_lists) {
        console.error("sorted_lists is undefined");
        return;
    }
    
    const now = new Date();
    const startDate = new Date(now.getTime() - days * 24 * 60 * 60 * 1000);

    // Фильтруем данные на основе выбранного диапазона дней    
    const filteredDataSets = sorted_lists.map(element => {
        console.log("Element Group:", element.group);
        console.log("Element Data Length Before Filter:", element.data.length);

        const filteredData = element.data.filter(once_data => {
            const dataDate = new Date(once_data.date);
            console.log("Data Date:", dataDate, "Start Date:", startDate, "Comparison:", dataDate >= startDate);
            return dataDate >= startDate;
        });

        console.log("Element Data Length After Filter:", filteredData.length);

        return {
            ...element,
            data: filteredData
        };
    });

    console.log(filteredDataSets);
    createAxes(filteredDataSets);

}


document.addEventListener('DOMContentLoaded', function() {
    // Обработчики для кнопок групп
    document.querySelectorAll('.group-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            toggleActive(this);
        });
    });

    // Обработчики для кнопок метрик
    document.querySelectorAll('.metric-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            get_metrics(this);
        });
    });

    function reload_metrics(customValue) {
        if (metricsData.list_likes[customValue]) {
            metricsData.list_likes[customValue].splice(0, metricsData.list_likes[customValue].length);
            metricsData.list_cnt_comments[customValue].splice(0, metricsData.list_cnt_comments[customValue].length);
            metricsData.list_reposts[customValue].splice(0, metricsData.list_reposts[customValue].length);
            metricsData.list_views[customValue].splice(0, metricsData.list_views[customValue].length);
            
            metricsData.list_audience_response[customValue].splice(0, metricsData.list_audience_response[customValue].length);
            metricsData.list_audience_engagement[customValue].splice(0, metricsData.list_audience_engagement[customValue].length);
            
            metricsData.list_cnt_posts[customValue].splice(0, metricsData.list_cnt_posts[customValue].length);
            metricsData.list_subscribers[customValue].splice(0, metricsData.list_subscribers[customValue].length);
                        
            fetch('js/russia-cities.json')
            .then(response => response.json())
            .then(russiaCities => {
                // Перебор населенных пунктов из demography
                let demography = JSON.parse(groups_subscribers_data[customValue]["demography"]) ;
                for (const city in demography) {
                    if (demography.hasOwnProperty(city)) {
                        // Поиск населенного пункта в данных из russia-cities.json
                        const foundCity = russiaCities.find(item => item.name === city);
                        if (foundCity) {
                            const iso_3166 = foundCity["region"]["iso_3166-2"];
                            if (cnt_subscribers_on_cities.hasOwnProperty(iso_3166)) {
                                cnt_subscribers_on_cities[iso_3166] -= demography[city];
                                if (cnt_subscribers_on_cities[iso_3166] <= 0) {
                                    delete cnt_subscribers_on_cities[iso_3166];
                                }
                            }                            
                        } else {
                            if (cnt_subscribers_on_cities.hasOwnProperty("-")) {
                                cnt_subscribers_on_cities["-"] -= demography[city];
                            }   
                        }
                    }
                }
            })
            .catch(error => {
                console.error('Ошибка при загрузке файла:', error);
            }); 
        
        }

    }
    
    
    function cleanZeroRegions() {
       for (const region in cnt_subscribers_on_cities) {
            if (cnt_subscribers_on_cities[region] === 0) {
                delete cnt_subscribers_on_cities[region];
            }
        }
    }

    function toggleActive(button) {
        const customValue = button.getAttribute('value');

        likes = 0;
        cnt_comments = 0;
        reposts = 0;
        views = 0;
        cnt_posts = 0;
        subscribers = 0;

        if (button.classList.contains("active")) {
            reload_metrics(customValue);
            button.classList.remove('active');
            
        } else {
            button.classList.add('active');
            console.log("Выбрана группа: " + customValue);
            
            let demography = JSON.parse(groups_subscribers_data[customValue]["demography"]) ;
            
            fetch('js/russia-cities.json')
            .then(response => response.json())
            .then(russiaCities => {
                // Перебор населенных пунктов из demography
                let iso_3166;
                        
                for (const city in demography) {
                    if (demography.hasOwnProperty(city)) {
                        // Поиск населенного пункта в данных из russia-cities.json
                        const foundCity = russiaCities.find(item => item.name === city);
                        if (foundCity) {
                            iso_3166 = foundCity["region"]["iso_3166-2"];
                            if (cnt_subscribers_on_cities.hasOwnProperty(iso_3166)) {
                                cnt_subscribers_on_cities[iso_3166] += demography[city];
                            } else {
                                cnt_subscribers_on_cities[iso_3166] = demography[city];
                            }                            
                            // console.log(`Населенный пункт: ${city}, Найден в данных:`, foundCity);
                        } else {
                            if (cnt_subscribers_on_cities.hasOwnProperty("-")) {
                                cnt_subscribers_on_cities["-"] += demography[city];
                            } else {
                                cnt_subscribers_on_cities["-"] = demography[city];
                            }    
                        }
                    }
                }
            })
            .catch(error => {
                console.error('Ошибка при загрузке файла:', error);
            }); 

            for (const [metricsKey, metricsDateItem] of Object.entries(groups[customValue])) {
                if (!metricsData.list_likes[customValue]) {
                    metricsData.list_likes[customValue] = [];
                    metricsData.list_cnt_comments[customValue] = [];
                    metricsData.list_reposts[customValue] = [];
                    metricsData.list_views[customValue] = [];
                    
                    metricsData.list_audience_response[customValue] = [];
                    metricsData.list_audience_engagement[customValue] = [];
                    
                    metricsData.list_cnt_posts[customValue] = [];
                    metricsData.list_subscribers[customValue] = [];
                }

                const date = new Date(Date.UTC(
                    parseInt(metricsDateItem['date_day_metrics'].split('-')[0]),
                    parseInt(metricsDateItem['date_day_metrics'].split('-')[1]) - 1,
                    parseInt(metricsDateItem['date_day_metrics'].split('-')[2])
                ));

                likes += metricsDateItem['likes'];
                cnt_comments += metricsDateItem['cnt_comments'];
                reposts += metricsDateItem['reposts'];
                views += metricsDateItem['views'];

                audience_engagement += metricsDateItem['audience_engagement'];
                audience_response += metricsDateItem['audience_response'];

                cnt_posts += metricsDateItem['cnt_posts'];
                subscribers += metricsDateItem['subscribers'];

                metricsData.list_likes[customValue].push({ date, value: metricsDateItem['likes'] });
                metricsData.list_cnt_comments[customValue].push({ date, value: metricsDateItem['cnt_comments'] });
                metricsData.list_reposts[customValue].push({ date, value: metricsDateItem['reposts'] });
                metricsData.list_views[customValue].push({ date, value: metricsDateItem['views'] });
                
                metricsData.list_audience_response[customValue].push({ date, value: metricsDateItem['audience_response'] });
                metricsData.list_audience_engagement[customValue].push({ date, value: metricsDateItem['audience_engagement'] });

                metricsData.list_cnt_posts[customValue].push({ date, value: metricsDateItem['cnt_posts'] });
                metricsData.list_subscribers[customValue].push({ date, value: metricsDateItem['subscribers'] });
            }
        }
        create_map();
    }

    window.get_metrics = function get_metrics(button) {
        const buttons = document.querySelectorAll('.btn-outline-info');
        buttons.forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');
        metric = button.value;

        // let sorted_lists;
        sorted_lists = [];
        switch (metric) {
            case 'likes': sorted_lists = getSortedData('list_likes'); break;
            case 'comments': sorted_lists = getSortedData('list_cnt_comments'); break;
            case 'reposts': sorted_lists = getSortedData('list_reposts'); break;
            case 'views': sorted_lists = getSortedData('list_views'); break;

            case 'audience_response': sorted_lists = getSortedData('list_audience_response'); break;
            case 'audience_engagement': sorted_lists = getSortedData('list_audience_engagement'); break;
            
            case 'cnt_posts': sorted_lists = getSortedData('list_cnt_posts'); break;
            case 'subscribers': sorted_lists = getSortedData('list_subscribers'); break;
            default:
                console.error("Неизвестная метрика:", metric);
                return;
        }

        createAxes(sorted_lists);

        if (!window.resizeHandlerAdded) {
            let resizeTimer;
            window.addEventListener("resize", () => {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(() => createAxes(sorted_lists), 200);
            });
            window.resizeHandlerAdded = true;
        }
    }

    function getSortedData(metric) {
        const data = metricsData[metric];

        return Object.entries(data || {}).map(([group, groupData]) => ({
            group,
            data: [...groupData].sort((a, b) => new Date(a.date) - new Date(b.date))
        }));
    }

    window.createAxes = function createAxes(dataSets) {
        // Очищаем предыдущий график
        d3.select("#metricsChart").selectAll("*").remove();

        // Получаем размеры контейнера
        const container = document.querySelector('.chart-container');
        const width = container ? container.clientWidth : 800;
        const height = container ? container.clientHeight : 400;

        // Создаем SVG с адаптивными размерами
        const svg = d3.select("svg")
            .attr("width", width)
            .attr("height", height)
            .attr("viewBox", `0 0 ${width} ${height}`)
            .attr("preserveAspectRatio", "xMidYMid meet");

        // Объединяем данные всех групп
        const allData = dataSets.flatMap(d =>
            d.data.map(item => ({
                ...item,
                date: new Date(item.date)
            }))
        );

        const margin = { top: 20, right: 50, bottom: 40, left: 70 };
        const chartWidth = width - margin.left - margin.right;
        const chartHeight = height - margin.top - margin.bottom;

        const g = svg.append("g").attr("transform", `translate(${margin.left},${margin.top})`);

        // Создаем шкалы
        const x = d3.scaleUtc()
            .domain(d3.extent(allData, d => d.date))
            .range([0, chartWidth]);

        const y = d3.scaleLinear()
            .domain([0, d3.max(allData, d => d.value)])
            .nice()
            .range([chartHeight, 0]);

        // Добавляем оси X
        g.append("g")
            .attr("class", "axis axis--x")
            .attr("transform", `translate(0,${chartHeight})`)
            .call(d3.axisBottom(x)
                .tickFormat(d3.utcFormat("%m-%d"))
                .tickValues(getTickValues(allData, x))
            )
            .selectAll("text")
            .style("text-anchor", "end")
            .attr("dx", "-.8em")
            .attr("dy", ".15em")
            .attr("transform", "rotate(-45)");

        // Добавляем оси Y
        g.append("g")
            .attr("class", "axis axis--y")
            .call(d3.axisLeft(y)
                .tickFormat(d3.format('d'))
                .ticks(5)
            );

        // Цветовая шкала
        const colorScale = d3.scaleOrdinal(d3.schemeCategory10);

        // Добавляем линии для каждой группы данных
        dataSets.forEach((data, index) => {
            const line = d3.line()
                .x(d => x(d.date))
                .y(d => y(d.value));

            g.append("path")
                .datum(data.data)
                .attr("class", "line")
                .attr("d", line)
                .style("stroke", colorScale(index))
                .style("fill", "none")
                .style("stroke-width", 2)
                .style("stroke-dasharray", function() {
                    return this.getTotalLength();
                })
                .style("stroke-dashoffset", function() {
                    return this.getTotalLength();
                })
                .transition()
                .duration(1000)
                .style("stroke-dashoffset", 0);

            // Добавляем точки для каждой группы данных
            const dots = g.selectAll(`.dot-${index}`)
                .data(data.data)
                .enter().append("circle")
                .attr("class", `dot dot-${index}`)
                .attr("cx", d => x(d.date))
                .attr("cy", d => y(d.value))
                .attr("r", 5)
                .style("fill", colorScale(index))
                .style("pointer-events", "visible")
                .on("click", function (event, d) {
                    console.log("Clicked on:", d);
 
                    const year = d.date.getFullYear();
                    const month = String(d.date.getMonth() + 1).padStart(2, '0'); // Месяцы начинаются с 0
                    const day = String(d.date.getDate()).padStart(2, '0');

                    const formattedDate = `${year}-${month}-${day}`;
                    const date_the_bet_posts = valid_groups_most_posts[data.group][formattedDate];

                    console.log(date_the_bet_posts);

                    let hash = date_the_bet_posts[metric][0]['hash'];
                    let post_id = date_the_bet_posts[metric][0]['vk_post'];
                    const parts = post_id.split('_');
                    let group_id = parts[2];
                    let id_post = parts[3];

                    const oldElement = document.getElementById(old_post_id);
                    if (oldElement) {
                        oldElement.remove();
                        old_post_id = post_id;
                    }

                    const newElement = document.createElement('div');
                    newElement.id = post_id;
                    newElement.className = 'for_vk_element';


                    // const container = document.getElementById('AnalytiksContainer');
                    const container = document.getElementsByClassName('for_vk_element');
                    if (container) {
                        container[0].appendChild(newElement);
                    }

                    VK.Widgets.Post(
                        post_id,
                        group_id,
                        id_post,
                        hash
                    );
                    // newElement.style.width = '40vw';

                });

            // Добавляем подсказки
            const tooltip = d3.select("#tooltip");

            dots.on("mouseover", function(event, d) {
                // console.log("Mouseover event triggered", event, d);
                tooltip
                    .style("display", "block")
                    .html(`<p>Группа: ${data.group}<br>Дата: ${d3.timeFormat("%Y-%m-%d")(d.date)}<br>Значение: ${d.value}</p>`)
                    .style("left", `${event.pageX + 10}px`)
                    .style("top", `${event.pageY - 20}px`);
            })
            .on("mouseout", function() {
                // console.log("Mouseout event triggered");
                tooltip.style("display", "none");
            });
        });

        // Функция для получения значений тиков
        function getTickValues(data, scale) {
            const count = Math.floor(chartWidth / 100); // Примерно по одному тику на 100px
            const step = Math.ceil(data.length / count);
            return data.filter((_, i) => i % step === 0).map(d => d.date);
        }

        // Обработчик изменения размера окна
        window.addEventListener('resize', function() {
            createAxes(dataSets);
        });
    }

    window.create_map = function create_map () {

        cleanZeroRegions();

        d3.select("#subs").selectAll("svg").remove();
        
        const container = document.querySelector('#subs .chart-container');
        const width = container ? container.clientWidth : 800;
        const height = container ? container.clientHeight : 800;


        var svg = d3.select("#subs .chart-container").append("svg") 
            .attr("viewBox", `0 0 ${width} ${height}`)    
            .attr("width", width)
            .attr("height", height);

        var projection = d3.geoAlbers() 
            .rotate([-105, 0])
            .center([-10, 65])
            .parallels([52, 64])
            .scale(700)
            .translate([width / 2, height / 2]);

        var path = d3.geoPath().projection(projection);

        Promise.all([            
            d3.json("js/russia_1e-7sr.json"),
            d3.csv("js/accidents.csv")
        ]).then(function(files) {
            var map = files[0];

            console.log(cnt_subscribers_on_cities);

            const colorScale = d3.scaleLinear()
                .domain([0, d3.max(Object.values(cnt_subscribers_on_cities))]) // Диапазон значений
                .range(["#222", "#fff"]); // Диапазон цветов от темного к светлому

            
            svg.append("g")
                .attr("class", "my-5 region")
                .selectAll("path")
                .data(topojson.feature(map, map.objects.russia).features)
                .enter().append("path")
                .attr("d", path)
                .style("fill", function (d) {
                    // Получение значения для региона или значение по умолчанию
                    const regionValue = cnt_subscribers_on_cities[d.properties.region] || 0;
                    if (regionValue === 0) {
                        return "#222";
                    }
                    return colorScale(regionValue);
                })
                .style("stroke", "#ccc")
                .style("stroke-width", "0.5px")
                .style("opacity", 0.8)
                
                
                // .on("click", function(event, d) {
                //     var currentColor = d3.select(this).style("fill");
                //     var isWhite = currentColor === "rgb(255, 255, 255)";
                //     var newColor = isWhite ? "#222" : "white";
                    
                //     d3.select(this)
                //         .transition() // Начинаем переход
                //         .duration(200) // Длительность перехода в миллисекундах
                //         .style("fill", newColor); 
                // });

                window.addEventListener('resize', function() {
                    create_map();
                });
        }).catch(function(error) {
            console.error("Error loading the files:", error);
        });    
    }
});