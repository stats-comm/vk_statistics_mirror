@extends('layouts.app')

@extends('layouts.components.navbar')

@section('title') Настройки @endsection

@section('nav_link') Настройки @endsection

@section('content')

    @include('layouts.notifications.errors')
    @include('layouts.notifications.messages')
    @include('layouts.notifications.notification')

    <div class="user-main-container">
        {{-- card of user --}}
        <section class="row user-section">
            <h5 class="text-center mb-3">Профиль</h5>
            <article class="d-flex flex-wrap justify-content-start gap-3">


                <div>
                    <span>Email: {{ $user_info->user_email }}</span><br>
                    <span>FI: {{ $user_info->user_name }}</span><br>
                    <span>BDate: {{ $user_info->user_bdate }}</span><br>
                    <span>vk_id: {{ $user_info->user_vk_user_id }}</span><br>
                    <span>Часовой пояс: {{ $user_info->user_timezone }}</span><br>
                    <span>Доступ: {{ $user_info->role_name }} до {{ $user_info->user_exparation_date }}
                        <button type="button" class="btn btn-outline-info w-100" data-bs-toggle="modal"
                            data-bs-target="#extendModal">
                            Продлить
                        </button>

                    </span><br>
                    <span>Разрешено групп: {{ $user_info->role_allowed_number_groups }}</span><br>
                    <span>Глубина дней: {{ $user_info->role_allowed_number_days }}</span><br>
                    {{-- <span>role_allowed_refresh_rate: {{ $user_info->role_allowed_refresh_rate }}</span><br> --}}
                    {{--Пережитки прошлого --}}
                </div>




            </article>
        </section>

        <section class="row user-section">
            <h5 class="text-center mb-3">выбор темы</h5>
            <article class="d-flex flex-wrap justify-content-start gap-3">

                <!-- Тема coffee -->
                <div class="theme-option">
                    <input type="radio" name="theme" class="SetThemeColor" value="coffee" id="btn_coffee" hidden>
                    <label for="btn_coffee" class="theme-card" style="background-color: #E5E0D8">
                        <img class="img-fluid theme-img" src="{{ asset('imgs/java.jpg') }}" alt="coffee theme">
                        <span style="color: #725C3A">coffee</span>
                    </label>
                </div>

                <!-- Тема neon -->
                <div class="theme-option">
                    <input type="radio" name="theme" class="SetThemeColor" value="neon" id="btn_neon" hidden>
                    <label for="btn_neon" class="theme-card" style="background-color: #333333">
                        <img class="img-fluid theme-img" src="{{ asset('imgs/neon.png') }}" alt="neon theme">
                        <span style="color: #7FE7EB">neon</span>
                    </label>
                </div>

            </article>
        </section>

        <script type="text/javascript">
            document.addEventListener('DOMContentLoaded', function () {
                if (savedThemeColors) {
                    const themeColors = JSON.parse(savedThemeColors);

                    if (themeColors['--main-bg-color'] === '#E5E0D8') {
                        document.querySelector('input[value="coffee"]').checked = true;
                    } else if (themeColors['--main-bg-color'] === '#333333') {
                        document.querySelector('input[value="neon"]').checked = true;
                    }
                };

                // Обработчики для кнопок метрик
                document.querySelectorAll('.SetThemeColor').forEach(btn => {
                    btn.addEventListener('click', function () {
                        SetThemeColor(this);
                    });
                });

                function SetThemeColor(button) {
                    let theme = button.value;
                    let themeColors = {};

                    switch (theme) {
                        case "coffee":
                            themeColors = {
                                '--main-bg-color': '#E5E0D8',
                                '--second-bg-color': '#E5E0D8',
                                '--text-color': '#725C3A',

                                '--glow-1': 'rgba(114, 92, 58, 0.5)',
                                '--glow-2': 'rgba(114, 92, 58, 0.25)',
                                '--glow-3': 'rgba(114, 92, 58, 0.1)'
                            };
                            break;
                        case "neon":
                            themeColors = {
                                '--main-bg-color': '#333333',
                                '--second-bg-color': '#2A4041',
                                '--text-color': '#7FE7EB',

                                '--glow-1': 'rgba(64, 224, 208, 0.6)',
                                '--glow-2': 'rgba(64, 224, 208, 0.3)',
                                '--glow-3': 'rgba(64, 224, 208, 0.15)'
                            };
                            break;
                        case "light":
                            themeColors = {
                                '--main-bg-color': '#E5E0D8',
                                '--second-bg-color': '#E5E0D8',
                                '--text-color': '#725C3A'
                            };
                            break;
                        default:
                            console.warn("Неизвестная тема" + theme);
                            return;
                    };

                    Object.entries(themeColors).forEach(([key, value]) => {
                        document.documentElement.style.setProperty(key, value);
                    });

                    localStorage.setItem('themeColors', JSON.stringify(themeColors));

                    if (button.type === "radio") button.checked = true;
                }
            })
        </script>

        <section class="row user-section">

            <!-- Подтверждение почты -->
            <h5 class="text-center mb-3">контактные данные</h5>
            <article class="row">
                <div class="col-sm-6">
                    <form method="post" action=" {{ route('verification.send') }} "
                        style="min-width: 22rem; display: flex; align-items: center;">
                        @csrf
                        <input class="form-control" style="margin-right: 3%; max-width: 21rem;" type="email" name="email"
                            id="email" placeholder="Адрес эл. почты" value="{{Auth::user()->email}}">
                        <button class="btn btn-outline-info w-100" type="submit" name="register"
                            value="register">отправить</button>
                    </form>
                </div>
                <div class="col-sm-6">
                    @if (Auth::user()->email_verified_at == null)
                        <p id="fail"> подтвердите вашу электронную почту, указанную при регистрации</p>
                    @else
                        <p id="great">почта подтверждена!</p>
                    @endif
                </div>
            </article>
            <!-- Подключение VK -->
            <article class="row">
                <div class="col-sm-6">
                    <a style="margin-right: 3%; max-width: 22rem;"
                        href="https://oauth.vk.com/authorize?client_id=52702289&display=page&redirect_uri=https://vkstatistics.ru/user/processing_info&scope=wall,users,groups,offline&response_type=token&v=5.199"
                        target="_self">
                        <button class="w-100 pt-2 pb-2 mb-2"
                            style="background-color: #0077FF; border: none; border-radius: 5px; cursor: pointer;">
                            <img src="/imgs/vk_text_logo_white.png" alt="" class="my_vk_btn_auth">
                        </button>
                    </a>

                    @if (Auth::user()->vk_access_token == null)
                        <form method="post" action=" {{ route('user.update_info') }} "
                            style="min-width: 22rem; display: flex; align-items: center;">
                            @csrf
                            <input class="form-control" style="margin-right: 3%; max-width: 21rem;" type="text"
                                name="access_token" id="access_token" placeholder="Вставьте токен">
                            <button class="btn btn-outline-info w-100" type="submit" name="register"
                                value="register">подтвердить</button>
                        </form>
                    @endif
                </div>

                <div class="col-sm-6">
                    @if (Auth::user()->vk_access_token == null)
                        <p id="fail">Подключите свой профиль ВКонтакте, чтобы получить доступ к основным функциям системы.
                            Просто нажмите кнопку и следуйте инструкциям!</p>
                        <p id="fail">Либо можете вставить токен самостоятельно в поле ниже.</p>
                    @else
                        <p id="great">ВКонтакте привязан!</p>
                    @endif
                    <p></p>
                </div>
            </article>
        </section>

        <section class="row user-section">

            <h5 class="text-center mb-3">смена часового пояса</h5>
            <article class="row">

                <div class="col-sm-6">

                    <form method="post" action=" {{ route('user.upd_password') }}"
                        style="min-width: 22rem; display: flex; align-items: center;">
                        @csrf
                        <div class="form-outline w-100">
                            <select class="form-select w-100" name="timezone" id="timezone">
                                @php
                                    $asiaTimezones = DateTimeZone::listIdentifiers(DateTimeZone::ASIA);
                                    $europeTimezones = DateTimeZone::listIdentifiers(DateTimeZone::EUROPE);
                                    $timezones = array_merge($asiaTimezones, $europeTimezones);
                                @endphp

                                @foreach($timezones as $timezone)
                                    <option value="{{ $timezone }}" {{ $selected_timezone == $timezone ? 'selected' : '' }}>
                                        {{ $timezone }}
                                    </option>
                                @endforeach
                            </select>

                            <div class="col-12 mt-3">
                                <button class="btn btn-outline-info w-100" type="submit" name="update">сменить</button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="col-sm-6 d-flex justify-content-start align-items-center">
                    <p>укажите ваш часовой пояс</p>
                </div>
            </article>
        </section>

        <!-- Смена пароля -->
        <section class="row user-section">

            <h5 class="text-center mb-3">смена пароля</h5>
            <article class="row">

                <div class="col-sm-6">
                    <form method="post" action=" {{ route('user.upd_password') }} ">
                        @csrf
                        {{-- @method('PUT') --}}
                        <div class="form-outline">
                            <input class="form-control" type="password" name="password" id="password"
                                placeholder="Введите новый пароль">
                            <input class="form-control mt-3" class="form-control" type="password"
                                name="password_confirmation" id="password_confirmation"
                                placeholder="Повторите новый пароль">

                            <div class="col-12 mt-3">
                                <button class="btn btn-outline-info w-100" type="submit" name="register"
                                    value="register">обновить</button>
                            </div>
                        </div>

                    </form>
                </div>

                <div class="col-sm-6 d-flex justify-content-evenly align-items-center">
                    <p>Пароль должен содержать не менее 6 символов, не должен содержать символы пробела и другие
                        спецсимволы,
                        такие как: @, #, $, %, &, и др.</p>
                </div>
            </article>
        </section>

        <section class="row user-section">

            <h5 class="text-center mb-3">удалить аккаунт</h5>
            <article class="row">
                <div class="col-sm-6">
                    <form method="post" action="{{ route('user.delete', auth()->user()->id) }}"
                        onsubmit="return confirmAction();">
                        @csrf
                        @method('DELETE')
                        <div class="col-12">
                            <button class="btn btn-outline-danger w-100 " type="submit" name="delete_user"
                                value="delete_user">удалить учетную запись</button>
                        </div>
                    </form>
                </div>

                <div class="col-sm-6">
                    <p>Вы действительно хотите удалить свой аккаунт?
                        <br>Это действие необратимо. Все связанные с аккаунтом данные будут потеряны.
                    </p>
                </div>

                <script>
                    function confirmAction() {
                        return confirm("Вы уверены, что хотите выполнить это действие?");
                    }
                </script>
            </article>
        </section>
    </div>


    <div class="modal fade" id="extendModal" tabindex="-1" aria-labelledby="extendModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="extendModalLabel">Продление доступа</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-4">Выберите период, на который хотите продлить доступ к сервису.</p>
                    <form id="extendForm" method="POST" action="">
                        {{-- {{ route('subscription.extend') }} --}}
                        @csrf
                        <input type="hidden" name="tariff_id" id="selectedTariffId" value="">

                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <div class="card tariff-card h-100" data-tariff-id="month">
                                    <div class="card-body text-center">
                                        <h5 class="">1 месяц</h5>
                                        <p class="card-text display-6">1 500 ₽</p>
                                        <div class="form-check">
                                            <input class="form-check-input tariff-radio" type="radio" name="tariff_option"
                                                id="tariff_month" value="month" data-amount="1500">
                                            <label class="form-check-label" for="tariff_month">
                                                Выбрать
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card tariff-card h-100" data-tariff-id="year">
                                    <div class="card-body text-center">
                                        <h5 class="">1 год</h5>
                                        <p class="card-text display-6">12 000 ₽</p>
                                        <div class="form-check">
                                            <input class="form-check-input tariff-radio" type="radio" name="tariff_option"
                                                id="tariff_year" value="year" data-amount="12000">
                                            <label class="form-check-label" for="tariff_year">
                                                Выбрать
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p>Оплата производится через платежный шлюз Robokassa</p>
                        <p>Оплата зачисляется в режиме online</p>
                        <p>Комиссия зависит от ставки за перевод вашего банка</p>
                        
                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-outline-info w-100" data-bs-dismiss="modal">В другой раз</button>
                            <button type="submit" class="btn btn-outline-info w-100" id="extendSubmitBtn" disabled>Продлить</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('extendForm');
            const submitBtn = document.getElementById('extendSubmitBtn');
            const tariffRadios = form.querySelectorAll('.tariff-radio');
            const tariffIdInput = document.getElementById('selectedTariffId');

            // Функция обновления состояния кнопки и выделения карточки
            function updateSelection() {
                const checked = form.querySelector('.tariff-radio:checked');
                if (checked) {
                    submitBtn.disabled = false;
                    tariffIdInput.value = checked.value;

                    // Снимаем выделение со всех карточек
                    document.querySelectorAll('.tariff-card').forEach(card => {
                        card.classList.remove('border-primary');
                    });
                    // Добавляем выделение на выбранную карточку
                    const parentCard = checked.closest('.tariff-card');
                    if (parentCard) {
                        parentCard.classList.add('border-primary');
                    }
                } else {
                    submitBtn.disabled = true;
                    tariffIdInput.value = '';
                }
            }

            // Слушаем изменения радиокнопок
            tariffRadios.forEach(radio => {
                radio.addEventListener('change', updateSelection);
            });

            // При открытии модалки предустановим первый вариант (1 месяц)
            // Это делает взаимодействие более удобным
            const modal = document.getElementById('extendModal');
            modal.addEventListener('show.bs.modal', function () {
                const firstRadio = document.getElementById('tariff_month');
                if (firstRadio) {
                    firstRadio.checked = true;
                    updateSelection();
                }
            });

            // При закрытии модалки сбрасываем выделение (опционально)
            modal.addEventListener('hide.bs.modal', function () {
                document.querySelectorAll('.tariff-card').forEach(card => {
                    card.classList.remove('border-primary');
                });
                tariffIdInput.value = '';
                submitBtn.disabled = true;
                // Можно также снять галочки, но тогда при повторном открытии опять будет выбран месяц
            });
        });
    </script>


@endsection