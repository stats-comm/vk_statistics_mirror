console.log('Hello, my js, it is analytiks');

console.log(groups);

// const data = [10, 20, 30, 40];

// const width = 400;
// const height = 400;
// const radius = Math.min(width, height) / 2;

// const svg = d3.select('svg')
//     .attr('width', width)
//     .attr('height', height)
//     .append('g')
//     .attr('transform', `translate(${width / 2}, ${height / 2})`); // Центрируем

// // Создаем генератор дуг
// const arc = d3.arc()
//     .innerRadius(0) // Внутренний радиус (0 для круговой диаграммы)
//     .outerRadius(radius); // Внешний радиус

// // Создаем генератор для областей
// const pie = d3.pie();

// // Создаем секторы для диаграммы
// const arcs = svg.selectAll('arc')
//     .data(pie(data))
//     .enter()
//     .append('g')
//     .attr('class', 'arc');

// // Добавляем дуги
// arcs.append('path')
//     .attr('d', arc)
//     .attr('fill', (d, i) => d3.schemeCategory10[i]); // Цвета для секторов

// // Добавляем текстовые метки
// arcs.append('text')
//     .attr('transform', d => `translate(${arc.centroid(d)})`) // Позиционирование текста
//     .attr('dy', '.35em') // Смещение по вертикали
//     .text(d => d.data); // Значение для отображения