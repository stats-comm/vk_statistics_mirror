@extends('layouts.base')

@section('content')
    <div class="col-12">
        <div class="row my-4">

            {{-- Sidebar --}}
            <div class="col-lg-3 d-none d-lg-block">
                <div id="toc" class="position-sticky" style="top: 20px;">
                    <div class="border-0 shadow-sm">
                        <div class="card-body p-3">
                            <h6 class="fw-bold mb-3">Содержание</h6>
                            <ul class="nav flex-column small" id="toc-list"></ul>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Content --}}
            <div class="col-12 col-lg-9">
                <div class="shadow-sm border-0">
                    <div class="card-body p-4 p-md-5">
                        <nav style="width: 22rem;" style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('lending') }}">lending</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('wellcome') }}">wellcome</a></li>
                                <li class="breadcrumb-item active" aria-current="page">users agreement</li>
                            </ol>
                        </nav>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h1 class="fw-bold mb-0">
                                Согласие на обработку персональных данных
                            </h1>
                        </div>

                        <p class="mb-5">
                            Версия 1.0 • Обновлено: <span id="updatedDate"></span>
                        </p>

                        {{-- Контент --}}
                        <div id="doc-content">

                            <h5>1. Общие положения</h5>
                            <p>Пользователь дает согласие на обработку персональных данных.</p>

                            <h5>2. Перечень данных</h5>
                            <p>Оператор обрабатывает:</p>
                            <ul>
                                <li>email</li>
                                <li>пароль</li>
                                <li>имя</li>
                                <li>ID</li>
                            </ul>

                            <h5>3. Цели обработки</h5>
                            <ul>
                                <li>доступ к сервису</li>
                                <li>аналитика</li>
                            </ul>

                            <h5>4. Правовые основания</h5>
                            <p>Согласие пользователя и исполнение договора.</p>

                            <h5>5. Токен доступа</h5>
                            <p>Используется только для API.</p>

                            <h5>6. Хранение данных</h5>
                            <p>До удаления аккаунта.</p>

                            <h5>7. Передача</h5>
                            <p>Только по закону или подрядчикам.</p>

                            <h5>8. Права пользователя</h5>
                            <ul>
                                <li>доступ</li>
                                <li>удаление</li>
                            </ul>

                            <h5>9. Отзыв согласия</h5>
                            <p>Удаление аккаунта или запрос.</p>

                            <h5>10. Заключение</h5>
                            <p>Согласие действует до отзыва.</p>

                        </div>

                    </div>
                </div>
            </div>

        </div>

    </div>


    <script>
        document.addEventListener("DOMContentLoaded", () => {

            const content = document.querySelector("#doc-content");
            const tocList = document.querySelector("#toc-list");

            const headings = content.querySelectorAll("h5");

            headings.forEach((h, i) => {
                const id = "section-" + (i + 1);
                h.id = id;

                const li = document.createElement("li");
                li.classList.add("nav-item");

                li.innerHTML = `
                <a href="#${id}" class="nav-link px-0 py-1 text-muted">
                    ${h.innerText}
                </a>
            `;

                tocList.appendChild(li);
            });

            // дата обновления
            const dateEl = document.getElementById("updatedDate");
            const today = new Date();
            dateEl.innerText = today.toLocaleDateString();

            // тема
            const toggle = document.getElementById("themeToggle");
            const body = document.body;

            const savedTheme = localStorage.getItem("theme");
            if (savedTheme) {
                body.setAttribute("data-theme", savedTheme);
            }

            toggle.addEventListener("click", () => {
                const current = body.getAttribute("data-theme");

                if (current === "dark") {
                    body.setAttribute("data-theme", "light");
                    localStorage.setItem("theme", "light");
                } else {
                    body.setAttribute("data-theme", "dark");
                    localStorage.setItem("theme", "dark");
                }
            });

        });
    </script>
@endsection
