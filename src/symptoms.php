<!-- Symptoms.php -->
<?php include('navbar.php');?>

<?php include('fetchandgetdata.php');?>

<?php
if(array_key_exists("buttonYes",$_POST)) {
  addVistor('symptoms');
  header("Location: treatment.php");
}
else if(array_key_exists("buttonNo",$_POST)) {
  addVistor('symptoms');
  // header("Location: prevention.php");
}
?>

<main>
    <!-- Header [Picture +Table of Contents] -->
    <div class="container p-3">
        <div class="row align-items-start p-3">
        <div class="col-lg-8 col-md-12">
        <img src="/resources/img/symptomheader.png" class="img-fluid w-100 m-3 object-fit-contain" />
        
        </div>
        <div class="col">
            <div class="card mx-auto my-3" style="width: 18rem;">
            <div class="card-body">
              <!-- htmlspecialchars()  converts certain pre-defined HTML special characters into their corresponding HTML entities. to prevent XSS Scripting-->
            <h5 class="card-title text-center"><?php echo htmlspecialchars(getCountbyBadge('symptoms'));?> visitor(s) collected </h5>
            <img src="/resources/img/symptombadge.png" class="img-fluid d-block mx-auto" style="height:13rem">
            <p class="text-center p-1">the Aedes Symptoms & Diagnosis Warrior Badge </p>
            

            </div>
        </div>
    </div>  
    
    <hr>

    <div class="row p-3" style="height: 100vh; overflow: hidden;">
    <div class="col-3" >
      <nav id="navbar-symptoms" class="h-100 flex-column align-items-stretch pe-4 border-end position-sticky top-0 ">
        <h5>Table of Content</h5>
        <hr>
        <nav class="nav nav-pills flex-column">
          <a class="nav-link" href="#common">Common Dengue Symptoms</a>
          <a class="nav-link" href="#severe">Severe Dengue Symtoms</a>
          <a class="nav-link" href="#diagnosis">How is it diagnosed? </a>
        </nav>
      </nav>
    </div>

    <div class="col-9 overflow-auto" id="main-content" style="height: 100vh;">
      <div data-bs-spy="scroll" data-bs-target="#navbar-symptoms" data-bs-smooth-scroll="true" class="scrollspy-example-2" tabindex="0">
        <div id=" intro">
          <!-- Brief Introduction -->

          <div class="container-fluid p-3">
                <h1>Symptoms & Diagnosis</h1>
                <p class="p-3" style="text-align: justify;">Most people with dengue have mild or no symptoms and will get better in 1–2 weeks. Rarely, dengue can be severe and lead to death. In tis module, we will be discussing about the common and severe symptoms of Dengue as well as the diagnosis process for Dengue.
                </p>
          </div>
        </div>

        <div id="common">
          <!-- Common Symptoms of Dengue -->
          <div class="container py-3">
            <h2>Common Dengue Symptoms</h2>
            <p class="px-3" style="text-align: justify;">If symptoms occur, they usually begin 4–10 days after infection and last for 2–7 days. Symptoms may include</p>
            <hr>
            <!-- Card of Symptoms + Pictures -->
            <div class="container text-center mx-auto">
              <div class="row align-items-start p-3">
                <div class="col-lg-6 col-md-12 p-3">
                <div class="card mx-auto" style="width: 18rem;">
                  <img src="https://totalcarefc.com/wp-content/uploads/2024/10/What-is-considered-a-High-Fever.png" class="card-img-top" alt="High Fever" style="height: 10rem;">
                  <div class="card-body">
                    <h5 class="card-title">High fever (40°C/104°F)</h5>
                  </div>
                </div>
                </div>

                <div class="col p-3">
                  <div class="card mx-auto" style="width: 18rem;">
                  <img src="https://regionalneurological.com/wp-content/uploads/2019/08/AdobeStock_244803452.jpeg" class="card-img-top" alt="Severe Headeche" style="height: 10rem;">
                  <div class="card-body">
                    <h5 class="card-title">Severe Headeche</h5>
                  </div>
                </div>
                </div>
              </div>

              <div class="row align-items-start p-3">
                <div class="col-lg-6 col-md-12 p-3">
                <div class="card mx-auto" style="width: 18rem;">
                  <img src="https://drmaggieyu.com/wp-content/uploads/2023/11/big_osteopenia.jpg" class="card-img-top" alt="Muscle and Joint Pains" style="height: 10rem;">
                  <div class="card-body">
                    <h5 class="card-title">Muscle and Joint Pains</h5>
                  </div>
                </div>
                </div>

                <div class="col p-3">
                  <div class="card mx-auto" style="width: 18rem;">
                  <img src="https://assets.clevelandclinic.org/transform/StoryPanel/90709354-620d-4088-832e-5af993de224f/person-Vomiting-Sick1-1336844381-770x533-1_jpg?w=3840&q=75" class="card-img-top" alt="Nausea/Vomiting" style="height: 10rem;">
                  <div class="card-body">
                    <h5 class="card-title">Nausea/Vomitting</h5>
                  </div>
                </div>
                </div>
              </div>

              <div class="row align-items-start p-3">
                <div class="col-lg-6 col-md-12 p-3">
                <div class="card mx-auto" style="width: 18rem;">
                  <img src="https://factdr.com/wp-content/uploads/2018/06/Lymphangitis-pain.png" class="card-img-top" alt="Swollen Glands" style="height: 10rem;">
                  <div class="card-body">
                    <h5 class="card-title">Swollen Glands</h5>
                  </div>
                </div>
                </div>

                <div class="col p-3">
                  <div class="card mx-auto" style="width: 18rem;">
                  <img src="https://www.sitarambhartia.org/wp-content/uploads/2018/07/dengue-rashes.jpg" class="card-img-top" alt="Rash" style="height: 10rem;">
                  <div class="card-body">
                    <h5 class="card-title">Rash</h5>
                  </div>
                </div>
                </div>
              </div>

            </div>
            
            <hr>

            <div class="container-fluid p-3">
                <div class="row">
                  <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/ff/Dengue_fever_symptoms.svg/960px-Dengue_fever_symptoms.svg.png" class="w-75 mx-auto" alt="Dengue Fever Symptoms Diagram" />
                </div>
                <div class="row">
                  <p class="text-center">
                    <i>Dengue Fever Symptoms | Wikipedia</i>
                  </p>
                </div>
            </div>

            <div class="container-fluid p-3">
                <div class="row">
                  <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/3/32/Course_of_Dengue_illness_vectorized.svg/776px-Course_of_Dengue_illness_vectorized.svg.png" class="w-75 mx-auto" alt="Course of Dengue illness" />
                </div>
                <div class="row">
                  <p class="text-center">
                    <i>Course of Dengue illness | Wikipedia</i>
                  </p>
                </div>
            </div>
          </div>
        </div>
        <div id="severe">
            <!-- Severe Symptoms of Dengue -->
          <div class="container py-3">
            <div class="container py-3">
            <h2>Severe Dengue Symptoms</h2>
            <p class="px-3" style="text-align: justify;">Individuals who are infected for the second time are at greater risk of severe dengue. Severe dengue symptoms often come after the fever has gone away:</p>
            <!-- Card of Symptoms + Pictures -->
            
            <hr>
            <!-- Card of Symptoms + Pictures -->
            <div class="container text-center mx-auto">
              <div class="row align-items-start p-3">
                <div class="col-lg-6 col-md-12 p-3">
                <div class="card mx-auto" style="width: 18rem;">
                  <img src="/resources/img/severeabdominalpain.jpg" class="card-img-top" alt="Severe Abdominal Pain" style="height: 10rem;">
                  <div class="card-body">
                    <h5 class="card-title">Severe Abdominal Pain</h5>
                  </div>
                </div>
                </div>

                <div class="col p-3">
                  <div class="card mx-auto" style="width: 18rem;">
                  <img src="https://emirateshospitals.ae/wp-content/uploads/2025/02/Rapid-breathing-scaled.jpg" class="card-img-top" alt="Rapid Breathing" style="height: 10rem;">
                  <div class="card-body">
                    <h5 class="card-title">Rapid Breathing</h5>
                  </div>
                </div>
                </div>
              </div>

              <div class="row align-items-start p-3">
                <div class="col-lg-6 col-md-12 p-3">
                <div class="card mx-auto" style="width: 18rem;">
                  <img src="https://images.onlymyhealth.com/imported/images/2023/March/16_Mar_2023/nosebleeding-in-summer-Main.jpg" class="card-img-top" alt="Bleeding Gums or ose " style="height: 10rem;">
                  <div class="card-body">
                    <h5 class="card-title">Bleeding Gums or Nose</h5>
                  </div>
                </div>
                </div>

                <div class="col p-3">
                  <div class="card mx-auto" style="width: 18rem;">
                  <img src="https://www.clipartmax.com/png/middle/94-947826_bruising-tarry-stools-vomiting-of-blood-or-blood-peptic-ulcer-disease.png" class="card-img-top" alt="Blood in Vomit or Stool" style="height: 10rem;">
                  <div class="card-body">
                    <h5 class="card-title">Blood in Vomit or Stool</h5>
                  </div>
                </div>
                </div>
              </div>

              <div class="row align-items-start p-3">
                <div class="col-lg-6 col-md-12 p-3">
                <div class="card mx-auto" style="width: 18rem;">
                  <img src="https://img1.wsimg.com/isteam/ip/bd1653b6-6dc0-49b0-b4d0-875cafc6d7ed/Nausea%20and%20Vomiting.jpeg" class="card-img-top border" alt="Persistent Vomiting" style="height: 10rem;">
                  <div class="card-body">
                    <h5 class="card-title">Persistent Vomiting</h5>
                  </div>
                </div>
                </div>

                <div class="col p-3">
                  <div class="card mx-auto" style="width: 18rem;">
                  <img src="https://cdn.myhealthteams.com/graphic/5d30ad9f65df6139bd692c51/woriginal/MyLymphomaTeam_Manage-Fatigue_1200x630-502698a7f1f1a48629a486eedad0376a.webp?1722540440" class="card-img-top" alt="Fatigue" style="height: 10rem;">
                  <div class="card-body">
                    <h5 class="card-title">Fatigue</h5>
                  </div>
                </div>
                </div>
              </div>

            </div>
            
            <hr>

            <p class="px-3" style="text-align: justify;">After recovery, people who have had dengue may feel tired for several weeks.</p>
          </div>
        </div>

        <div id="diagnosis">
        <div class="container py-3">
            <h2>How is it diagnosed?</h2>
            <p class="px-3" style="text-align: justify;">Dengue fever diagnosis primarily relies on blood tests. These tests can detect the dengue virus, its components, or antibodies produced by the body in response to the infection. A healthcare provider will consider symptoms and medical history, and may perform a blood test to confirm dengue fever or rule out other similar illnesses. </p>
            <!-- Horizontal Card of Diagnosis  + Pictures -->
            <div class="container-fluid p-3">
            <div class="card my-3" >
              <div class="row g-0 p-3 ">
                <div class="col-md-4 ">
                  <img src="https://doctorsonliens.com/articles/wp-content/uploads/2020/11/why-getting-a-medical-evaluation-after-an-accident-is-so-important-main-image-woman-getting-an-evaluation2.jpg" class="img-fluid rounded-start w-100" alt="Clinical Evaluation" style="height:15rem">
                </div>
                <div class="col-md-8">
                  <div class="card-body">
                    <h5 class="card-title">Clinical Evaluation</h5>
                    <p class="card-text">
                      <ul>
                        <li>A doctor will assess your symptoms, medical history, and travel history. </li>
                        <li>Key symptoms include high fever, headache, pain behind the eyes, joint and muscle pain, nausea, vomiting, and a skin rash. </li>
                        <li>Other potential symptoms include lethargy, restlessness, and signs of circulatory collapse. </li>
                    </ul></p>
                  </div>
                </div>
              </div>
            </div>

            <div class="card my-3" >
              <div class="row g-0 p-3 ">
                <div class="col-md-4 ">
                  <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQqvMfZBZBURk0UOvUZfvL9PWRTdOE3g3Szqw&s" class="img-fluid rounded-start w-100" alt="Blood Test" style="height:15rem">
                </div>
                <div class="col-md-8">
                  <div class="card-body">
                    <h5 class="card-title">Blood Test</h5>
                    <p class="card-text">
                      <ul>
                        <li>Dengue Virus Antigen Detection (NS1):This test looks for the NS1 protein of the dengue virus, which is released into the blood during infection </li>
                        <li>Antibody Test: These tests detect IgM and IgG antibodies </li>
                        <li>Molecular Tests(PCR): These tests detect the virus's genetic material (RNA) in the blood</li>
                    </ul></p>
                  </div>
                </div>
              </div>
              </div>

              <div class="card my-3" >
              <div class="row g-0 p-3 ">
                <div class="col-md-4 ">
                  <img src="https://www.who.int/images/default-source/departments/ntd-library/dengue/mosquito-borne-virus-detection-in-blood-samples-(c)-b-ferguson.tmb-1200v.jpg?Culture=en&sfvrsn=c512ca65_4" class="img-fluid rounded-start w-100" alt="Other Diagnosis Test" style="height:15rem">
                </div>
                <div class="col-md-8">
                  <div class="card-body">
                    <h5 class="card-title">Other Diagnosis Test</h5>
                    <p class="card-text">
                      <ul>
                        <li>Complete Blood Cell Count: This test may reveal low platelet and white blood cell counts </li>
                        <li>Liver Panel: This test may show elevated liver enzymes</li>
                    </ul></p>
                  </div>
                </div>
              </div>
              </div>

            </div>  
          </div>
        </div>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
    </div>

<!-- To let user know thay have finished the course -->

<div class="modal" id="scrollModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Congratulations</h5>
      </div>
      <div class="modal-body">
      <img src="/resources/img/symptombadge.png" class="img-fluid d-block mx-auto">
        <p class="text-center">You are now an Aedes Symptom & Diagnosis Warrior! Here is your badge.</p>
        
      </div>
      <div class="modal-footer">
        <p class="w-100">Would you like to proceed to Treatment & Care?</p>
        <form method="post">
          <button type="submit" class="btn btn-secondary"  name="buttonNo" data-bs-dismiss="modal" >No</button>
          <button type="submit" class="btn btn-primary" name="buttonYes" >Yes</button>
        </form>
        
      </div>
    </div>
  </div>
</div>

</div>


</main>
<?php include('footer.php'); ?>