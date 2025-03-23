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
    const result = groups.find(item => item.name === customValue);

    console.log(customValue);
    console.log(result);
    
    createAxes();
    
}


function createAxes() {
    // Данные для графика
    const data = [30, 86, 168, 234, 32, 67, 45, 98, 120, 200];

    const svg = d3.select("svg");
    const margin = { top: 20, right: 30, bottom: 40, left: 40 };
    const width = +svg.attr("width") - margin.left - margin.right;
    const height = +svg.attr("height") - margin.top - margin.bottom;

    const g = svg.append("g").attr("transform", `translate(${margin.left},${margin.top})`);
    
    g.selectAll("*").remove();

    // Создание шкалы X
    const x = d3.scaleBand()
        .domain(data.map((d, i) => i))
        .range([0, width])
        .padding(0.1);
        
    // Создание шкалы Y
    const y = d3.scaleLinear()
        .domain([0, d3.max(data)])
        .nice()
        .range([height, 0]);

    // Создание функции линии
    const line = d3.line()
        .x((d, i) => x(i) + x.bandwidth() / 2) // Центрируем точки по оси X
        .y(d => y(d));

    // Добавление оси X
    g.append("g")
        .attr("class", "axis axis--x")
        .attr("transform", `translate(0,${height})`)
        .call(d3.axisBottom(x).tickFormat(i => i + 1));

    // Добавление оси Y
    g.append("g")
        .attr("class", "axis axis--y")
        .call(d3.axisLeft(y));

    // Добавление линии
    g.append("path")
        .datum(data)
        .attr("class", "line")
        .attr("d", line);

    // Добавление точек
    g.selectAll(".dot")
        .data(data)
        .enter().append("circle")
        .attr("class", "dot")
        .attr("cx", (d, i) => x(i) + x.bandwidth() / 2)
        .attr("cy", d => y(d))
        .attr("r", 5);
}
