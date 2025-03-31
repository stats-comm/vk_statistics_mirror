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
    console.log(customValue);
    console.log(groups[customValue]);
    var list_likes = list_cnt_posts = list_cnt_comments = list_reposts = list_subscribers = [];
    var likes = cnt_posts = cnt_comments = reposts = subscribers = 0;  
    for (var metrics in groups[customValue]) {
        likes += groups[customValue][metrics]['likes'];
        
        // list_likes.push(groups[customValue][metrics]['likes']);
        
        list_likes.push({
                            date: groups[customValue][metrics]['date_day_metrics'],
                            value: groups[customValue][metrics]['likes']
                        });
        
        cnt_posts += groups[customValue][metrics]['cnt_posts'];
        cnt_comments += groups[customValue][metrics]['cnt_comments'];
        reposts += groups[customValue][metrics]['reposts'];
    }
    
    // console.log("like: " + likes);
    // console.log("cnt_posts: " + cnt_posts);
    // console.log("cnt_comments: " + cnt_comments);
    // console.log("reposts: "+ reposts);
    console.log(list_likes);
    createAxes(list_likes);
    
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

    g.append("path")
        .datum(data)
        .attr("class", "line")
        .attr("d", line);

    // Добавление точек
    g.selectAll(".dot")
        .data(data)
        .enter().append("circle")
        .attr("class", "dot")
        .attr("cx", d => x(new Date(d.date)))
        .attr("cy", d => y(d.value))
        .attr("r", 5);
}
