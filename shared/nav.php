<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<nav class="navbar navbar-expand-lg bg-light shadow-sm py-3 mb-4">
  <div class="container">
    <a class="navbar-brand fw-bold fs-4" href="/myproject/index.php">University System</a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto gap-2 align-items-lg-center">
        
        <!-- Departments -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-dark fw-semibold my-dropdown-btn" href="#" role="button">
            Departments
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/myproject/departments/add.php">Add Department</a></li>
            <li><a class="dropdown-item" href="/myproject/departments/list.php">Departments List</a></li>
          </ul>
        </li>

        <!-- Doctors -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-dark fw-semibold my-dropdown-btn" href="#" role="button">
            Doctors
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/myproject/doctors/add.php">Add Doctor</a></li>
            <li><a class="dropdown-item" href="/myproject/doctors/list.php">Doctors List</a></li>
          </ul>
        </li>

        <!-- Students -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-dark fw-semibold my-dropdown-btn" href="#" role="button">
            Students
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/myproject/students/add.php">Add Student</a></li>
            <li><a class="dropdown-item" href="/myproject/students/list.php">Students List</a></li>
          </ul>
        </li>

        <!-- Courses -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-dark fw-semibold my-dropdown-btn" href="#" role="button">
            Courses
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/myproject/courses/add.php">Add Course</a></li>
            <li><a class="dropdown-item" href="/myproject/courses/list.php">Courses List</a></li>
          </ul>
        </li>

        <!-- Employees -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-dark fw-semibold my-dropdown-btn" href="#" role="button">
            Employees
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/myproject/employees/add.php">Add Employee</a></li>
            <li><a class="dropdown-item" href="/myproject/employees/list.php">Employees List</a></li>
          </ul>
        </li>

        <!-- Users -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-dark fw-semibold my-dropdown-btn" href="#" role="button">
            Users
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/myproject/users/add.php">Add User</a></li>
            <li><a class="dropdown-item" href="/myproject/users/list.php">Users List</a></li>
          </ul>
        </li>

      </ul>

    
      <div class="d-flex align-items-center ms-lg-3">
          <?php 
          if (session_status() === PHP_SESSION_NONE) {
              session_start();
          }

          if (isset($_SESSION['id'])) { 
          ?>
            
              <span class="me-2 fw-semibold text-dark small">مرحباً، <?php echo $_SESSION['username'] ?? ''; ?></span>
              <form action="/myproject/logout.php" method="POST" class="m-0">
                  <button class="btn btn-outline-dark btn-sm opacity-50 fw-semibold" type="submit">Logout</button>
              </form>
          <?php 
          } else { 
          ?>
             
              <a href="/myproject/login.php" class="btn btn-outline-dark btn-sm">Login</a>
          <?php 
          } 
          ?>
      </div>

    </div>
  </div>
</nav>


<script>
document.addEventListener('click', function(event) {
    let clickedLink = event.target.closest('.my-dropdown-btn');
    
    if (clickedLink) {
        event.preventDefault();
        let parentLi = clickedLink.closest('.dropdown');
        let menu = parentLi.querySelector('.dropdown-menu');
        
        document.querySelectorAll('.dropdown-menu').forEach(m => {
            if (m !== menu) m.classList.remove('show');
        });
        
        menu.classList.toggle('show');
    } else {
        document.querySelectorAll('.dropdown-menu').forEach(m => {
            m.classList.remove('show');
        });
    }
});
</script>

<style>
  body {
    
    background-size: cover !important;
    background-position: center !important;
    background-repeat: no-repeat !important;
    background-attachment: fixed !important;
  }

  .navbar-nav .nav-link:hover, 
  .navbar-brand:hover {
      background-color: rgba(0, 0, 0, 0.05) !important;
      color: #49a9f8 !important;
      border-radius: 5px;
      transition: 0.3s ease;
  }

  .navbar-brand {
      transition: 0.3s ease;
      padding: 5px 10px;
      border-radius: 5px;
  }
</style>