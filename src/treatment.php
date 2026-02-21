<!-- Treatment.php -->
<?php include('navbar.php');?>

<?php include('fetchandgetdata.php');?>

<?php
if(array_key_exists("buttonYes",$_POST)) {
  addVistor('treatment');
  header("Location: prevention.php");
}
else if(array_key_exists("buttonNo",$_POST)) {
  addVistor('treatment');
  // header("Location: prevention.php");
}
?>

<main>
    <!-- Header [Picture +Table of Contents] -->
    <div class="container p-3">
        <div class="row align-items-start p-3">
        <div class="col-lg-8 col-md-12">
        <img src="/resources/img/treatmentheader.png" class="img-fluid w-100 m-3 object-fit-contain" />
        </div>
        <div class="col">
            <div class="card mx-auto my-3" style="width: 18rem;">
            <div class="card-body">
              <!-- htmlspecialchars()  converts certain pre-defined HTML special characters into their corresponding HTML entities. to prevent XSS Scripting-->
            <h5 class="card-title text-center"><?php echo htmlspecialchars(getCountbyBadge('treatment'));?> visitor(s) collected </h5>
            <img src="/resources/img/treatmentbadge.png" class="img-fluid d-block mx-auto" style="height:13rem">
            <p class="text-center p-1">the Aedes Treatment & Care Warrior Badge </p>
            

            </div>
        </div>
    </div>  
    
    <hr>

    <div class="row p-3" style="height: 100vh; overflow: hidden;">
    <div class="col-3" >
      <nav id="navbar-treatment" class="h-100 flex-column align-items-stretch pe-4 border-end position-sticky top-0">
        <h5>Table of Content</h5>
        <hr>
        <nav class="nav nav-pills flex-column">
          <a class="nav-link" href="#what">What to do if infected?</a>
          <a class="nav-link" href="#compare">Home remedies vs. hospital care</a>
          <a class="nav-link" href="#warning">Warning signs that require immediate medical attention</a>
          <a class="nav-link" href="#emergency">List of emergency contacts or hotlines</a>
        </nav>
      </nav>
    </div>

    <div class="col-9 overflow-auto" id="main-content" style="height: 100vh;">
      <div data-bs-spy="scroll" data-bs-target="#navbar-treatment" data-bs-smooth-scroll="true" class="scrollspy-example-2" tabindex="0">
        <div id=" #intro">
          <!-- Brief Introduction -->

          <div class="container-fluid p-3" >
                <h1>Treatment & Care</h1>
                <p class="p-3" style="text-align: justify;">There isn't a specific cure or antiviral medication for dengue fever. Treatment focuses on managing symptoms and preventing complications. This typically involves supportive care like pain relief with acetaminophen (paracetamol), staying hydrated, and getting adequate rest. Hospitalization may be necessary for severe cases. In this module, we will be looking at what should one do if infected and how do home remedies and hospital care differ when it comes to a Dengue patient.
                </p>

                <div class="container-fluid p-3">
                <div class="row">
                <iframe width="560" height="500" src="https://www.youtube.com/embed/bcgNrMjS5ag?si=OISzlW8UJqHxknok" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </div>
                <div class="row">
                  <p class="text-center">
                  <i>Cure For Dengue Fever? | CNA Insider</i>
                  </p>
                </div>
            </div>
          </div>
        </div>

        <div id="what">
          <!-- What to do if infected -->
          <div class="container py-3">
            <h2>What to do if infected?</h2>
            <p class="px-3" style="text-align: justify;">Dengue patient should:</p>
            <table class="table table-striped table-hover 
table-bordered p-3 m-3">
              <thead>
                <tr>
                  <th scope="col">Things to do</th>
                  <th scope="col">Description</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th>Rest</th>
                  <td class="p-2">Adequate rest is essential to help the body recover. Dengue often causes fatigue, and resting can help alleviate symptoms and speed up recovery.</td>
                </tr>
                <tr>
                  <th>Drink plenty of fluids</th>
                  <td class="p-2">Fluids are crucial to prevent dehydration, which is a common complication of Dengue. Drink water, oral rehydration solutions (ORS), electrolyte drinks, fruit juices, and clear broths. Dehydration can worsen symptoms, therefore maintaining fluid intake is vital.</td>
                </tr>
                <tr>
                  <th>Use Acetaminophen (Paracetamol) for Pain</th>
                  <td class="p-2">Acetaminophen (Paracetamol) can help with fever and pain relief. It is generally safe for Dengue patients when used correctly.<br><br> <small><strong>[IMPORTANT] </strong> Never exceed the recommended dosage of paracetamol, as it can cause liver damage in high doses.</small></td>
                </tr>
                <tr>
                  <th>Avoid Non-Steroidal Anti-Inflammatory Drugs (NSAIDs):</th>
                  <td class="p-2">Do not take NSAIDs like ibuprofen, aspirin, or naproxen, as these can increase the risk of bleeding in people with Dengue.
                    <br><br><small><strong>[IMPORTANT] </strong>Aspirin is dangerous because it can increase the risk of bleeding complications, especially in the case of Dengue hemorrhagic fever.</small>
                  </td>
                </tr>
                <tr>
                  <th>Monitor Symptoms:</th>
                  <td class="p-2">Monitor your temperature and symptoms regularly. Keep track of any changes in how you feel.If you experience any worsening symptoms, especially signs of severe Dengue (e.g., bleeding, intense abdominal pain, or shock), seek medical attention immediately.
                  </td>
                </tr>
                <tr>
                  <th>Seek Medical Help:</th>
                  <td class="p-2">A blood test is crucial to track the severity of the infection.Visit the doctor for a blood test and regular check-ups, especially for platelet count and hematocrit levels, as Dengue can cause a drop in platelets and fluid leakage from blood vessels, which can lead to shock.
                  </td>
                </tr>
                <tr>
                  <th>Avoid Mosquito Bites:</th>
                  <td class="p-2">Since Dengue is transmitted by Aedes mosquitoes, it’s essential to avoid further mosquito bites to prevent the spread of the virus to others. Use mosquito repellent, wear long sleeves and pants, and stay in a mosquito-proof environment.
                  </td>
                </tr>
                <tr>
                  <th>Follow Doctor’s Instructions:</th>
                  <td class="p-2">Always follow the advice of healthcare providers. They may recommend other supportive treatments based on your specific condition.
                  </td>
                </tr>
                <tr>
                  <th>Avoid self-medication with antibiotics:</th>
                  <td class="p-2"> Dengue is a viral infection and antibiotics are not effective.
                  </td>
                </tr>
                <tr>
                  <th>Avoid alcohol consumption:</th>
                  <td class="p-2">Alcohol can strain the liver, especially when taking acetaminophen.
                  </td>
                </tr>
              </tbody>
            </table>
        
          </div>
        </div>
        <div id="compare">
            <!-- Home remedies vs. hospital care -->
          <div class="container py-3">
            <div class="container py-3">
            <h2>Home Remedies vs. Hospital Care</h2>
            <p class="px-3" style="text-align: justify;">Individuals who are infected for the second time are at greater risk of severe dengue. Severe dengue symptoms often come after the fever has gone away:</p>
            <!-- Home remedies vs. hospital care -->
            <div class="container text-center mx-auto">
              <div class="row align-items-start p-3">
                <div class="col p-3">
                <div class="card mx-auto" style="width: 20rem;">
                  <img src="https://images.healthshots.com/healthshots/en/uploads/2024/10/30124233/dengue-fever-1.jpg" class="card-img-top" alt="Home Remedy" style="height: 10rem;">
                  <div class="card-body">
                    <h5 class="card-title">Home Remedies</h5>
                    <ul style="text-align: justify;">
                      <li><B>Rest:</B> Adequate sleep is vital to help the body recover.</li>
                      <li><B>Hydration: </B> Drinking water, oral rehydration solutions, and clear fluids can help with dehydration.</li>
                      <li><B>Fever Management: </B> Use a cool compress on your forehead or take a lukewarm bath to bring down the fever. Do not take cold baths.</li>
                      <li><B>Pain Relief: </B> Mild pain relief medications like paracetamol (acetaminophen) can be taken, but consult with a doctor.</li>
                    </ul>
                    <br>

                  </div>
                </div>
                </div>

                <div class="col p-3">
                  <div class="card mx-auto" style="width: 20rem;">
                  <img src="https://domf5oio6qrcr.cloudfront.net/medialibrary/5973/l0420h16207260479155.jpg" class="card-img-top" alt="Severe Headeche" style="height: 10rem;">
                  <div class="card-body">
                    <h5 class="card-title">Hospital Care</h5>
                    <ul style="text-align: justify;">
                      <li><B>Intravenous Fluids:</B> In some cases, intravenous fluids may be administered to prevent dehydration, especially if oral intake is insufficient.</li>
                      <li><B>Blood Tests:</B> Monitoring platelet count, hematocrit, and white blood cell count may be necessary in the hospital.
                      </li>
                      <li><B>Oxygen Therapy: </B> In severe cases, oxygen may be required to maintain blood oxygen levels.</li>
                      <li><B>Important: </B> MIf symptoms worsen, immediate hospital care is needed.</li>
                    </ul>
                  </div>
                </div>
                </div>
              </div>
              </div>
            
          </div>
        </div>

        <div id="warning">
        <div class="container py-3">
            <!-- Warning signs -->
            <h2>Warning signs that require immediate medical attention</h2>
            <p class="px-3" style="text-align: justify;">If you or someone else shows any of the following symptoms, seek immediate medical attention:</p>
            <ul>
                <li>Severe abdominal pain or tenderness</li>
                <li>Persistent vomiting</li>
                <li>Bleeding (nosebleeds, gum bleeding, or blood in vomit or stool)</li>
                <li>Difficulty breathing</li>
                <li>Extreme fatigue or weakness</li>
                <li>Cold or clammy skin</li>
                <li>Low blood pressure, fainting, or dizziness</li>
                <li>Rapid heartbeat or pulse</li>
            </ul>            
          </div>
        </div>

        <div id="emergency">
        <div class="container py-3">
            <!-- List of emergency contacts or hotlines -->
            <h2>List of emergency contacts or hotlines in Malaysia</h2>
            <p class="px-3" style="text-align: justify;">It's always a good idea to keep a list of these emergency numbers readily accessible. Therefore, the below provide a list of emrgency numbers or hotlines that can be contact when needed.</p>
            <table class="table table-striped table-hover 
table-bordered p-3 m-3">
              <thead>
                <tr>
                  <th scope="col" class="text-center">Emergency contacts / Hotlines</th>
                  <th scope="col" class="text-center">Description</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th class="text-center">999</th>
                  <td class="p-2" >This is the primary emergency number in Malaysia. It connects to the Malaysian Emergency Response System (MERS), which coordinates with various emergency such as:
                    <ul>
                        <li>Police</li>
                        <li>Fire and Rescue Department (Bomba)</li>
                        <li>Ministry of Health (Hospitals)</li>
                        <li>Civil Defence Department (Pertahanan Awam)</li>
                        <li>Malaysian Maritime Enforcement Agency (MMEA)</li>
                    </ul>
                  </td>
                </tr>
                <tr >
                  <th class="text-center">112</th>
                  <td  class="p-2" >You can also dial 112 from any mobile phone in Malaysia. This number will also redirect you to the 999 Response Centres, even if your phone is locked or has no credit.</td>
                </tr>
                <tr>
                  <th class="text-center">994</th>
                  <td  class="p-2" >Fire and Rescue Department (Bomba) <br><br><small><strong>[IMPORTANT] </strong> This might be an alternative direct line in some areas, but 999 is the integrated number </small></td>
                </tr>
                <tr>
                  <th class="text-center">991</th>
                  <td  class="p-2" >Civil Defence (Jabatan Pertahanan Awam Malaysia) <br><br><small><strong>[IMPORTANT] </strong> This might be an alternative direct line in some areas, but 999 is the integrated number </small></td>
                </tr>
                <tr class="p-2">
                  <th class="text-center">03-9285 1576</th>
                  <td class="p-2" >
                    <ul>
                        <li>St. John Ambulance Malaysia (SJAM)</li>
                        <li>24 hours private ambulance services</li>
                    </ul>
                  </td>
                </tr>
                <tr>
                  <th class="text-center"> +603 4257 8122</th>
                  <td class="p-2" >
                  Malaysian Red Crescent (MRC)
                  </td>
                </tr>
                <tr>
                  <th class="text-center">03-2164 7919</th>
                  <td class="p-2" >24 hours Red Crescent Private Ambulance Services
                  </td>
                </tr>
              </tbody>
            </table>

            <p class="px-3" style="text-align: justify;">Important Reminders During Emergencies:</p>
            <ul class="px-5">
                <li>Call 999 first for the fastest and most reliable help in critical situations.</li>
                <li>Provide a clear description of the emergency.</li>
                <li>State your exact location with as many details or landmarks as possible.</li>
                <li>Stay on the line and wait for instructions from the operator.</li>
                <li>Follow the instructions given by the emergency services personnel.</li>
            </ul>
          </div>
        </div>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
    </div>
</div>

<div class="modal" id="scrollModal" tabindex="-1">
<div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Congratulations</h5>
      </div>
      <div class="modal-body">
      <img src="/resources/img/treatmentbadge.png" class="img-fluid d-block mx-auto">
        <p class="text-center">You are now an Aedes Treatment & Care Warrior! Here is your badge.</p>
        
      </div>
      <div class="modal-footer">
        <p class="w-100">Would you like to proceed to Prevention & Control?</p>
        <form method="post">
          <button type="submit" class="btn btn-secondary"  name="buttonNo" data-bs-dismiss="modal" >No</button>
          <button type="submit" class="btn btn-primary" name="buttonYes" >Yes</button>
        </form>
        
      </div>
    </div>
  </div>
</div>



</main>
<?php include('footer.php'); ?>