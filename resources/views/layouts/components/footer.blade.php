<footer class="container d-flex justify-content-center align-items-center py-2">

    <div class="text-center">
        <ul class="nav justify-content-center mb-3" id="footer_bottom">
            <li class="nav-item"><a href="/" class="nav-link px-2 text-body-secondary">Home</a></li>
            <li class="nav-item"><a href="{{ route('login') }}" class="nav-link px-2 text-body-secondary">Login</a></li>
            <li class="nav-item"><a href="{{ route('wellcome') }}" class="nav-link px-2 text-body-secondary">Register</a></li>

            <li class="nav-item"><a href="{{ route('PublicOfferta') }}" class="nav-link px-2 text-body-secondary">PublicOfferta</a></li>
            <li class="nav-item"><a href="{{ route('UsersAgreement') }}" class="nav-link px-2 text-body-secondary">UsersAgreement</a></li>
            {{-- <li class="nav-item"><a href="#" class="nav-link px-2 text-body-secondary">FAQs</a></li> --}}
        </ul>

        <div class="text-center">
            <a href="/" class="text-muted text-decoration-none me-2">
                <img src="/imgs/logo.png" alt="" style="width: 30px;">
            </a>

            <span class="py-2 px-5">© 2024-2026</span>
        </div>
    </div>

</footer>