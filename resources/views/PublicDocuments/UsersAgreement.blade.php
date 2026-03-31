@extends('layouts.base')

@section('content')
    <div class="col-12">
        <div class="row my-4">

<div class="col-12 col-lg-10 offset-lg-1">

        <div class="shadow-sm border-0 my-4">
            <div class="card-body p-4 p-md-5">
                        <nav style="width: 22rem;" style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('lending') }}">lending</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('wellcome') }}">wellcome</a></li>
                                <li class="breadcrumb-item active" aria-current="page">users agreement</li>
                            </ol>
                        </nav>

                        <h1 class="mb-4 text-center fw-bold">
                            Cогласие на обработку персональных данных
                        </h1>

                        <p class="mb-5">
                            Версия 1.0 • Обновлено: <span id="updatedDate"></span>
                        </p>

                        <div id="doc-content">

                            <h5 class="fw-bold mt-4">1. Общие положения</h5>
                            <p>Пользователь дает согласие на обработку персональных данных.</p>

                            <h5 class="fw-bold mt-4">2. Перечень данных</h5>
                            <p>Оператор обрабатывает:</p>
                            <ul>
                                <li>email</li>
                                <li>пароль</li>
                                <li>имя</li>
                                <li>ID</li>
                            </ul>

                            <h5 class="fw-bold mt-4">3. Цели обработки</h5>
                            <ul>
                                <li>доступ к сервису</li>
                                <li>аналитика</li>
                            </ul>

                            <h5 class="fw-bold mt-4">4. Правовые основания</h5>
                            <p>Согласие пользователя и исполнение договора.</p>

                            <h5 class="fw-bold mt-4">5. Токен доступа</h5>
                            <p>Используется только для API.</p>

                            <h5 class="fw-bold mt-4">6. Хранение данных</h5>
                            <p>До удаления аккаунта.</p>

                            <h5 class="fw-bold mt-4">7. Передача</h5>
                            <p>Только по закону или подрядчикам.</p>

                            <h5 class="fw-bold mt-4">8. Права пользователя</h5>
                            <ul>
                                <li>доступ</li>
                                <li>удаление</li>
                            </ul>

                            <h5 class="fw-bold mt-4">9. Отзыв согласия</h5>
                            <p>Удаление аккаунта или запрос.</p>

                            <h5 class="fw-bold mt-4">10. Заключение</h5>
                            <p>Согласие действует до отзыва.</p>

                        </div>

                    </div>
                </div>
            </div>

        </div>

    </div>
@endsection