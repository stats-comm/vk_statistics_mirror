console.log('Hello, my js, it is analytiks');

function toggleActive(button) {
    const buttons = document.querySelectorAll('.list-group-item');
    buttons.forEach(btn => {
        btn.classList.remove('active');
    });
    button.classList.add('active');
}

function toggleActive(button) {
    const buttons = document.querySelectorAll('.list-group-item');
    buttons.forEach(btn => btn.classList.remove('active'));
    button.classList.add('active');

    const customValue = button.getAttribute('value');
    
    console.log("Выбрана группа: " + customValue);
    
    // Инициализация массивов
    const list_likes = [];
    const list_cnt_posts = [];
    const list_cnt_comments = [];
    const list_reposts = [];
    const list_subscribers = [];

    // Инициализация счетчиков
    let likes = 0;
    let cnt_posts = 0;
    let cnt_comments = 0;
    let reposts = 0;
    let subscribers = 0;

    // Обработка данных
    for (var metrics in groups[customValue]) {
        likes += groups[customValue][metrics]['likes'];
        cnt_posts += groups[customValue][metrics]['cnt_posts'];
        cnt_comments += groups[customValue][metrics]['cnt_comments'];
        reposts += groups[customValue][metrics]['reposts'];

        // Добавление данных в массивы
        list_likes.push({
            date: groups[customValue][metrics]['date_day_metrics'],
            value: groups[customValue][metrics]['likes']
        });
        list_cnt_posts.push({
            date: groups[customValue][metrics]['date_day_metrics'],
            value: groups[customValue][metrics]['cnt_posts']
        });
        list_cnt_comments.push({
            date: groups[customValue][metrics]['date_day_metrics'],
            value: groups[customValue][metrics]['cnt_comments']
        });

        list_reposts.push({
            date: groups[customValue][metrics]['date_day_metrics'],
            value: groups[customValue][metrics]['reposts']
        });
        list_subscribers.push({
            date: groups[customValue][metrics]['date_day_metrics'],
            value: groups[customValue][metrics]['subscribers']
        });
    }

    const sorted_list_likes = [...list_likes].sort((a, b) => new Date(a.date) - new Date(b.date));
    const sorted_list_cnt_posts = [...list_cnt_posts].sort((a, b) => new Date(a.date) - new Date(b.date));
    const sorted_list_cnt_comments = [...list_cnt_comments].sort((a, b) => new Date(a.date) - new Date(b.date));
    const sorted_list_reposts = [...list_reposts].sort((a, b) => new Date(a.date) - new Date(b.date));
    const sorted_list_subscribers = [...list_subscribers].sort((a, b) => new Date(a.date) - new Date(b.date));

    createAxes(sorted_list_likes);
    
    let resizeTimer;
    window.addEventListener("resize", () => {
    clearTimeout(resizeTimer); // избегаем частых перерисовок
    resizeTimer = setTimeout(() => createAxes(sorted_list_likes), 200); // дебаунс 200 мс
    });
}

function get_likes(button) {
    console.log(sorted_list_likes);
    
}


function createAxes(data) {

    const width = 800;
    const height = 300;
    const svg = d3.select("svg")
                .attr("width", width)
                .attr("height", height);

    
    const margin = { top: 20, right: 30, bottom: 40, left: 40 };
    const chartWidth = width - margin.left - margin.right;
    const chartHeight = height - margin.top - margin.bottom;
    
    svg.selectAll("g").remove();

    const g = svg.append("g").attr("transform", `translate(${margin.left},${margin.top})`);

    // Создание шкалы X
    const x = d3.scaleTime()
        .domain(d3.extent(data, d => new Date(d.date))) // Устанавливаем диапазон дат
        .range([0, chartWidth]);
    
    // Создание шкалы Y
    const y = d3.scaleLinear()
        .domain([0, d3.max(data, d => d.value)])
        .nice()
        .range([chartHeight, 0]);

    // Добавление оси X
    g.append("g")
        .attr("class", "axis axis--x")
        .attr("transform", `translate(0,${chartHeight})`)
        .call(d3.axisBottom(x).tickFormat(d3.timeFormat("%Y-%m-%d"))); // Форматирование даты

    // Добавление оси Y
    g.append("g")
        .attr("class", "axis axis--y")
        .call(d3.axisLeft(y));

    // Создание функции линии
    const line = d3.line()
        .x(d => x(new Date(d.date))) 
        .y(d => y(d.value)); 

    // g.append("path")
    //     .datum(data)
    //     .attr("class", "line")
    //     .attr("d", line);
    g.append("path")
        .datum(data)
        .attr("class", "line")
        .attr("d", line)
        .style("stroke-dasharray", function() {
            return this.getTotalLength(); // Длина пути
        })
        .style("stroke-dashoffset", function() {
            return this.getTotalLength();
        })
        .transition()
        .duration(1000)
        .style("stroke-dashoffset", 0);

    // Добавление точек
    g.selectAll(".dot")
        .data(data)
        .enter().append("circle")
        .attr("class", "dot")
        .attr("cx", d => x(new Date(d.date)))
        .attr("cy", d => y(d.value))
        .attr("r", 5);
}
