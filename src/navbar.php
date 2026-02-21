<!-- header.php -->
<?php 
  // Get the current page name
  $current_page = basename($_SERVER['PHP_SELF']);
?>

<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SAYNO dengue</title>
        <link rel="icon" type="image/png" sizes="16x16" href="https://cdn-icons-png.flaticon.com/512/4975/4975996.png">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
        <link rel="stylesheet" href="/resources/stylesheet.css">
      </head>
      <body>
        <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-xl ng-body-tertiary bg-info-subtle">
        <div class="container-fluid">
            <a class="navbar-brand " href="#" style="font-weight: bold;">
                <!-- <img src="C:/um/class/Y3S2/Open Source/Assignment1/SayNoDengue/resources/img/logo.png" alt="SAYNOdengue logo" width="50" height="24"> -->
                <img src="/resources/img/logo.png" alt="SAYNOdengue logo" width="50" height="50" class="m-2">
                SayNoDengue
            </a>

            <button class="navbar-toggler " type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
              </button>
              <div class="collapse navbar-collapse px-3" id="navbarNav">
                <ul class="navbar-nav w-100 justify-content-end">
                  <li class="nav-item px-3 ">
                    <a class="nav-link <?php echo ($current_page == 'home.php') ? 'active' : ''; ?>" href="home.php">HOME</a>
                  </li>
                  <li class="nav-item px-3">
                    <a class="nav-link <?php echo ($current_page == 'about.php') ? 'active' : ''; ?>" href="about.php">ABOUT DENGUE</a>
                  </li>
                  <li class="nav-item px-3">
                    <a class="nav-link <?php echo ($current_page == 'symptoms.php') ? 'active' : ''; ?>" href="symptoms.php">SYMPTOMS & DIAGNOSIS</a>
                  </li>
                  <li class="nav-item px-3">
                    <a class="nav-link <?php echo ($current_page == 'treatment.php') ? 'active' : ''; ?>" href="treatment.php">TREATMENT & CARE</a>
                  </li>
                  <li class="nav-item px-3">
                    <a class="nav-link <?php echo ($current_page == 'prevention.php') ? 'active' : ''; ?>" href="prevention.php">PREVENTION & CONTROLS</a>
                  </li>
                  <li class="nav-item px-3">
                    <a class="nav-link <?php echo ($current_page == 'game.php') ? 'active' : ''; ?>" href="game.php">SPOT AEDES!</a>
                  </li>
                </ul>
              </div> 

        </div>
    </nav>