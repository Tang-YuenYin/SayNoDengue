<!-- home.php -->
 <!-- include contents in navbar.php and  fetchandgetdata.php-->
<?php include('navbar.php');?>
<?php include('fetchandgetdata.php');?>

<!-- To process report -->

<?php
if($_SERVER["REQUEST_METHOD"]=="POST"){
  //isset check if data is not null and set
    $reportDate = isset($_POST['date']) ? trim($_POST['date']) : '';
    $reportCity = isset($_POST['location']) ? trim($_POST['location']) : '';

    $countFile = '../resources/file/caseCount.txt';
    $reportLogFile = '../resources/file/caseReported.txt'; 

    // --- 1. Save the new report to a log file (optional) ---
    //file_put_contents(): This is a built-in PHP function that writes a string to a file
    //LOCK_EX: This constant tells file_put_contents() to acquire an exclusive lock on the file while it's being written to.
    if (!empty($reportDate) && !empty($reportCity)) {
        $logEntry = $reportDate . "," . $reportCity . "\n";
        file_put_contents($reportLogFile, $logEntry, FILE_APPEND | LOCK_EX);
    }

    // --- 2. Read existing case counts ---
    $caseCounts = [];
    if (file_exists($countFile)) {
        $lines = file($countFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $data = explode(',', trim($line));
            if (count($data) === 2 && $data[0] != 'city') {
                $city = trim($data[0]);
                $count = intval(trim($data[1]));
                $caseCounts[$city] = $count;
            }
        }
    }

    // --- 3. Update or add the city count and increment total ---
    if (!empty($reportCity)) {
        if (isset($caseCounts[$reportCity])) {
            $caseCounts[$reportCity]++;
        } else {
            $caseCounts[$reportCity] = 1;
        }

        if (isset($caseCounts['total'])) {
            $caseCounts['total']++;
        } else {
            $caseCounts['total'] = 1;
        }

        // --- 4. Sort the array by count (descending) ---
        arsort($caseCounts);

        // --- 5. Write the updated and sorted data back to the file ---
        $fileContent = "city,count\n"; // Add header
        foreach ($caseCounts as $city => $count) {
            $fileContent .= $city . "," . $count . "\n";
        }

        file_put_contents($countFile, $fileContent, LOCK_EX);

        $modal='<div class="modal" id="tqModal" tabindex="-1">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Dengue Case Reported Successfully.</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            <img src="/resources/img/reportbadge.png" class="img-fluid d-block mx-auto">
              <p class="text-center">Here is a Aedes Reporter Warrior Badge as a token of appreciation. Thank you for your input. </p>
              
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>';
              
      echo $modal;
      echo '<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
      <script>
          var myModal = new bootstrap.Modal(document.getElementById("tqModal"));
          myModal.show();
      </script>';

    }
}
?>

<main>
     <!-- Carousel + Report Dengue Case -->
    <div class="container-fluid p-3">
        <div class="row p-3">
          <div class="col-lg-8 col-md-12">
            <!-- data-bs-ride="carousel" automatically start cycling through the slides of the carousel when the page loads  -->
            <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel" style="height:25rem">
            <div class="carousel-indicators">
              <button type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
              <button type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide-to="1" aria-label="Slide 2"></button>
              <button type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide-to="2" aria-label="Slide 3"></button>
              <button type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide-to="3" aria-current="true" aria-label="Slide 3"></button>
              <button type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide-to="4" aria-label="Slide 4"></button>
              <button type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide-to="5" aria-label="Slide 5"></button>
              <button type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide-to="6" aria-label="Slide 6"></button>
            </div>
                <div class="carousel-inner" >
                  <div class="carousel-item active">
                    <img src="/resources/img/homeHeader.png" class="d-block w-100 object-fit-contain" alt="logo" >
                  </div>
                  <div class="carousel-item">
                    <img src="/resources/img/aboutDengueHeader.png" class="d-block w-100 object-fit-contain" alt="About Dengue" >
                  </div>
                  <div class="carousel-item">
                    <img src="/resources/img/symptomheader.png" class="d-block w-100 object-fit-contain" alt="Symptom & Diagnosis">
                  </div>
                  <div class="carousel-item">
                    <img src="/resources/img/treatmentheader.png" class="d-block w-100 object-fit-contain" alt="Treatment & Care"  >
                  </div>
                  <div class="carousel-item">
                    <img src="/resources/img/preventheader.png" class="d-block w-100 object-fit-contain" alt="Prevention & Control"  >
                  </div>
                  <div class="carousel-item">
                    <img src="/resources/img/spotheader.png" class="d-block w-100 object-fit-contain" alt="Spot Aedes" >
                  </div>
                  <div class="carousel-item">
                    <img src="/resources/img/reportheader.png" class="d-block w-100 object-fit-contain" alt="Report Dengue Case" >
                  </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
                  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
                  <span class="carousel-control-next-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Next</span>
                </button>
              </div>

        </div>
          <div class="col-lg-4 col-md-12 pe-3 mx-auto" id="report">
            <div class="card" >
                <div class="card-body">
                  <h3 class="card-title text-center">Dengue Case Report</h3>
                  <br>
                  <div class="container p-3 bg-info-subtle w-75">
                    <h5 class="card-subtitle mb-2 text-body-secondary text-center">Total Cases Reported:   </h5>
                    <p class="card-text text-center"><?php echo getTotalCase();?> </p>
                  </div>
                  <br>
                  <div class="container p-3">
                    <table class="table table-dark table-hover text-center">
                    <h6 class="card-subtitle mb-2 text-body-secondary text-center">Top 3 Cities with the Most Reported Dengue Cases  </h6>
                      <thead>
                        <th>City</th>
                        <th>Count</th>
                      </thead>
                      <?php echo getTop3()?>

                    </table>
                  </div>

                  <!-- Buton to triger modal -->
                  <button type="button" class="btn btn-primary d-block mx-auto mb-3" data-bs-toggle="modal" data-bs-target="#reportModal">Report Case!</button>
                  
                </div>
              </div>
        </div>
        </div>
      </div>

      <br>

      <!-- Introduction -->
      <div class="container-fluid p-3">
        <h1>Welcome to SayNoDengue !</h1>
        <p class="p-3" style="text-align: justify;">SayNoDengue is a website dedicated to raising awareness about Dengue Fever. We provide comprehensive information on Dengue from various angles, including what it is, its symptoms and diagnosis, prevention and control measures, and treatment and care.
          Along the journey, you will be able to collect Dengue Warrior Badges to celebrate your accomplishments in the way.

          Additionally, we allow users to report Dengue cases by submitting details such as dates and locations, helping display potential hotspots in a table form. 
          We also offer a simple game that teaches you how to identify potential Aedes larvae breeding grounds and what steps you can take to prevent their spread.
          </p>

          <p class="ps-3">
            Join us in spreading awareness and taking action to combat Dengue Fever!
          </p>
    </div>
    

    <!-- Card View for each Page -->
    <div class="container-fluid pb-5">
        <h2 class="ps-3">What do we cover?</h2>
        <div class="container-fluid p-3">
        <div class="card my-3 p-3 " >
            <div class="row g-0 ">
              <div class="col-md-4">
                <img src="/resources/img/aboutbadge.png" class="img-fluid rounded-start d-block mx-auto" alt="about" style="height:15rem">
              </div>
              <div class="col-md-8">
                <div class="card-body">
                  <h5 class="card-title">About Dengue</h5>
                  <p class="card-text"><strong>What is Dengue?</strong><br>
                    In this module, we'll help you understand the following: 
                  <ul>
                    <li>Definition of Dengue</li>
                    <li>History of Dengue</li>
                    <li>How it spreads</li>
                    <li>Types of viruses involved</li>
                    <li>Lifecycle of the Aedes mosquito</li>
                  </ul></p>
                  <p class="card-text"><a href="about.php"><small class="text-body-secondary">LEARN MORE</small></a></p>
                </div>
              </div>
            </div>
          </div>

          <div class="card my-3 p-3 ">
            <div class="row g-0 ">
              <div class="col-md-4">
                <img src="/resources/img/symptombadge.png" class="img-fluid rounded-start d-block mx-auto" alt="sypmtom" style="height:15rem">
              </div>
              <div class="col-md-8">
                <div class="card-body">
                  <h5 class="card-title">Symptoms & Diagnosis</h5>
                  <p class="card-text"><strong>How do we know if we’ve been infected, and how is Dengue diagnosed?</strong><br>
                    In this section, we’ll discuss about :
                    <ul>
                      <li>Common Symptoms of Dengue</li>
                      <li>Signs of severe Dengue</li>
                      <li>How it’s diagnosed</li>
                    </ul></p>
                    <p class="card-text"><a href="symptoms.php"><small class="text-body-secondary">LEARN MORE</small></a></p>
                </div>
              </div>
            </div>
          </div>

          <div class="card my-3 p-3">
            <div class="row g-0 ">
              <div class="col-md-4">
                <img src="/resources/img/treatmentbadge.png" class="img-fluid rounded-start d-block mx-auto" alt="treatment" style="height:15rem">
              </div>
              <div class="col-md-8">
                <div class="card-body">
                  <h5 class="card-title">Treatment & Care</h5>
                  <p class="card-text">What if I get Dengue? Is it the end of the world?
                    Don’t worry! Here, we’ll discuss the common treatments used for Dengue and the care needed for patients. This page will include:
                    <ul>
                      <li>What to do if you get infected</li>
                      <li>Home remedies vs. hospital care</li>
                      <li>Warning signs that need immediate medical attention</li>
                      <li>A list of emergency contacts or hotlines</li>
                    </ul>                    
                  </p>
                  <p class="card-text"><a href="treatment.php"><small class="text-body-secondary">LEARN MORE</small></a></p>
                </div>
              </div>
            </div>
          </div>

          <div class="card my-3 p-3" >
            <div class="row g-0 ">
              <div class="col-md-4">
                <img src="/resources/img/preventionbadge.png" class="img-fluid rounded-start d-block mx-auto" alt="prevention" style="height:15rem">
              </div>
              <div class="col-md-8">
                <div class="card-body">
                  <h5 class="card-title">Prevention & Control</h5>
                  <p class="card-text"><strong>Prevention is always better than cure.</strong><br>
                    This module will cover : 
                  <ul>
                    <li>General prevention tips</li>
                    <li>Tips on how to avoid mosquito bites</li>
                    <li>Tips to control mosquito breeding grounds</li>
                    <li>Community involvement</li>
                  </ul>
                  </p>
                    <p class="card-text"><a href="prevention.php"><small class="text-body-secondary">LEARN MORE</small></a></p>
                </div>
              </div>
            </div>
          </div>

          <div class="card my-3 p-3">
            <div class="row g-0 ">
              <div class="col-md-4">
                <img src="/resources/img/spotaedesbadge.png" class="img-fluid rounded-start d-block mx-auto" alt="game" style="height:15rem">
              </div>
              <div class="col-md-8">
                <div class="card-body">
                  <h5 class="card-title">Spot Aedes!</h5>
                  <p class="card-text">This is a fun game that teaches you :
                    <ul>
                      <li>How to spot potential Aedes breeding grounds in your surroundings</li>
                      <li>What actions you should take</li>
                    </ul>
                    Just join the fun!</p>
                    <p class="card-text"><a href="game.php"><small class="text-body-secondary">LEARN MORE</small></a></p>
                </div>
              </div>
            </div>
          </div>

          <div class="card my-3 p-3 ">
          <div class="row g-0 ">
            <div class="col-md-4">
              <img src="/resources/img/reportbadge.png" class="img-fluid rounded-start d-block mx-auto" alt="report" style="height:15rem">
            </div>
            <div class="col-md-8">
              <div class="card-body">
                <h5 class="card-title">Report Dengue!</h5>
                <p class="card-text">If you've noticed any Dengue cases, feel free to :
                  <ul>
                    <li>Report Dengue cases</li>
                    <li>Identify the top 3 Dengue Fever hotspot</li>
                  </ul></p>
                <p class="card-text"><small class="text-body-secondary">A single drop could create endless ripples.</small></p>
                <p class="card-text"><a href="#report"><small class="text-body-secondary">LEARN MORE</small></a></p>
              </div>
            </div>
          </div>
        </div>
        </div>

      
      </div>
        
    </div>

    <!-- Modal Report Form-->
<div class="modal fade" id="reportModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Report Form</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <form method="POST">
        <div class="mb-3">
          <label for="dateInput" class="form-label">Date: </label>
          <input type="date" class="form-control"  name="date" id="exampleInputDate" placeholder="DD/MM/YYYY" aria-describedby="date">
        </div>
        <div class="mb-3">
          <label for="location" class="form-label">Location:</label>
          <input type="text" class="form-control" id="exampleInputLocation" placeholder="CityD" name="location" aria-describedby="date">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Submit</button>
      </div>
      </form>
    </div>
  </div>
</div>


    </main>
    
<?php include('footer.php'); ?>