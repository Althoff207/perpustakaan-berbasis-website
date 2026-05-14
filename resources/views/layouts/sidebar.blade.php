<nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
    <div class="sb-sidenav-menu">
        <div class="nav">
            <div class="sb-sidenav-menu-heading">Menu</div>
            <a class="nav-link" href="{{ route('home') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-circle"></i></div>
                Dashboard
            </a>
            <a class="nav-link" href="{{ route('about') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-circle"></i></div>
                About
            </a>
            <a class="nav-link" href="{{ route('books.index') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-circle"></i></div>
                Book
            </a>
            <a class="nav-link" href="{{ route('authors.index') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-circle"></i></div>
                Author
            </a>
            <a class="nav-link" href="{{ route('categories.index') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-circle"></i></div>
                Category
            </a>
            <a class="nav-link" href="{{ route('admins.index') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-circle"></i></div>
                Admin
            </a>
            <a class="nav-link" href="{{ route('students.index') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-circle"></i></div>
                Student
            </a>
        </div>
    </div>
</nav>