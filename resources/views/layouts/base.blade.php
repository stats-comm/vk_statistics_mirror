<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> @yield('title') </title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">  -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="{{ asset('css/my.css') }}">

    {{-- D3 --}}
    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/d3/7.4.4/d3.min.js"></script>
    <script async  type="text/javascript" src="https://d3js.org/queue.v1.min.js"></script> --}}
    <!-- <script async  type="text/javascript" src="https://d3js.org/topojson.v1.min.js"></script> -->
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    

    <script
        type="text/javascript"
        src="https://vk.com/js/api/openapi.js?168"
        charset="windows-1251"
    ></script>

    {{-- табулятор - вывод таблицы с метриками --}}
    <link href="https://unpkg.com/tabulator-tables@6.3.0/dist/css/tabulator.min.css" rel="stylesheet">
    <script src="https://unpkg.com/tabulator-tables@6.3.0/dist/js/tabulator.min.js"></script>

    <!-- flatpickr настройка полей времени -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script async  src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <script src="{{ asset('js/group-search.js') }}"></script>
</head>


<body>
    
    <div class="container px-2">
        <div class="row">
            @yield('content')
        </div>
    </div>

    
    <script type="text/javascript">
        const savedThemeColors = localStorage.getItem('themeColors');
        if (savedThemeColors) {
            try {
                const parsedColors = JSON.parse(savedThemeColors);
                Object.entries(parsedColors).forEach(([key, value]) => {
                    document.documentElement.style.setProperty(key, value);
                });
            } catch (e) {
                console.warn("Ошибка при чтении сохранённой темы:", e);
            }
        }
        document.addEventListener("DOMContentLoaded", function() {
            flatpickr(".timepicker", {
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i",
                time_24hr: true,
            });
        });
    </script>
</body>

</html>
