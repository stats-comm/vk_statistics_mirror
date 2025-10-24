window.create_map = function create_map () {

        cleanZeroRegions();

        d3.select("#subs").selectAll("svg").remove();
        
        const container = document.querySelector('#subs .chart-container');
        const width = container ? container.clientWidth : 800;
        const height = container ? container.clientHeight : 800;


        var svg = d3.select("#subs .chart-container")
            .append("svg")
            .attr("width", width)
            .attr("height", height*2)
            .attr("viewBox", `0 0 ${width} ${height}`)    
            .attr("preserveAspectRatio", "xMidYMid meet");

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