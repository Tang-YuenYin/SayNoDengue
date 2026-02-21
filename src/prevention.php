<!-- Prevention.php -->
<?php include('navbar.php');?>

<?php include('fetchandgetdata.php');?>

<?php
if(array_key_exists("buttonYes",$_POST)) {
  addVistor('prevent');
  header("Location: game.php");
}
else if(array_key_exists("buttonNo",$_POST)) {
  addVistor('prevent');
  // header("Location: prevention.php");
}
?>



<main>
    <!-- Header [Picture +Table of Contents] -->
    <div class="container p-3">
        <div class="row align-items-start p-3"  >
        <div class="col-lg-8 col-md-12">
        <img src="/resources/img/preventheader.png" class="img-fluid w-100 m-3 object-fit-contain" />
        </div>
        <div class="col">
            <div class="card mx-auto my-3" style="width: 18rem;">
            <div class="card-body">
              <!-- htmlspecialchars()  converts certain pre-defined HTML special characters into their corresponding HTML entities. to prevent XSS Scripting-->
            <h5 class="card-title text-center"><?php echo htmlspecialchars(getCountbyBadge('prevent'));?> visitor(s) collected </h5>
            <img src="/resources/img/preventionbadge.png" class="img-fluid d-block mx-auto" style="height:13rem">
            <p class="text-center p-1">the Aedes Prevention & Control Warrior Badge </p>
            

            </div>
        </div>
    </div>  
    
    <hr>

    <div class="row p-3" style="height: 100vh; overflow: hidden;">
    <div class="col-3" >
      <nav id="navbar-prevention" class="h-100 flex-column align-items-stretch pe-4 border-end position-sticky top-0">
        <h5>Table of Content</h5>
        <hr>
        <nav class="nav nav-pills flex-column">
        <a class="nav-link" href="#preventiontip">Prevention Tips</a>
          <a class="nav-link" href="#bite">How to prevent mosquito bites?</a>
          <a class="nav-link" href="#breeding">Controlling mosquito breeding grounds </a>
          <a class="nav-link" href="#community">Community involvement tips</a>
        </nav>
      </nav>
    </div>

    <div class="col-9 overflow-auto" id="main-content" style="height: 100vh;">
      <div data-bs-spy="scroll" data-bs-target="#navbar-prevention" data-bs-smooth-scroll="true" class="scrollspy-example-2" tabindex="0">
        <div id=" #intro">
          <!-- Brief Introduction -->

          <div class="container-fluid p-3">
                <h1>Prevention & Controls</h1>

                <div class="container-fluid p-3">
                <div class="row">
                <iframe width="560" height="500" src="https://www.youtube.com/embed/LYfw_86Z3GI?si=5o0pPZuQ-J1EvOMF" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </div>
                <div class="row">
                  <p class="text-center">
                  <i>Treatment and Prevention Against Dengue | Free Med Education</i>
                  </p>
                </div>
            </div>
          </div>
        </div>

        <div id="preventiontip">
            <!-- Prevention Tips -->
            <div class="container py-3">
            <h2>Prevention Tips</h2>
            <p class="px-3" style="text-align: justify;">Here are dengue fever prevention tips: </p>
            <ul>
              <li>Taking Vaccine [Dengvaxia and Qdenga] to protect against dengue infection </li>
              <li>Fogging</li>
              <li>Participate in community clean-up efforts to remove breeding sites.</li>
              <li>Ensure proper disposal of trash to prevent water accumulation.</li>
              <li>Trim bushes and clear vegetation where mosquitoes can rest.</li>
              <li>Support community awareness campaigns on dengue prevention.</li>
            </ul>

            <p class="px-3" style="text-align: justify;">There are still more preventions tips that are categorized into how to prevent mosquito bite and controlling breeding grounds</p>

            </div>
        </div>

        <div id="bite">
          <!--How to prevent mosquito bites-->
          <div class="container py-3">
            <h2>How to prevent mosquito bites?</h2>
            <p class="px-3" style="text-align: justify;">To prevent mosquitoes from biting us, we should: </p>
            <!-- Card of what should be done -->
            <div class="container text-center mx-auto">
              <div class="row align-items-start p-3">
                <div class="col">
                <div class="card mx-auto my-3" style="width: 18rem; height:17rem">
                  <img src="https://www.prudential.la/export/sites/default/prudential-la/en/.galleries/images/jacket-jeans-sneakers-366x206.jpg" class="card-img-top" alt="Prevention Tip 1" style="height: 10rem;">
                  <div class="card-body">
                    <h5 class="card-title">Wear clothes that cover as much of your body as possible</h5>
                  </div>
                </div>
                </div>

                <div class="col">
                  <div class="card mx-auto my-3" style="width: 18rem;height:17rem">
                  <img src="https://www.shutterstock.com/image-vector/woman-sleeping-under-bed-canopy-600nw-2315231109.jpg" class="card-img-top" alt="Net" style="height: 10rem;">
                  <div class="card-body">
                    <h5 class="card-title">Use mosquito nets sprayed with insect repellent if sleeping during the day</h5>
                  </div>
                </div>
                </div>
              </div>

              <div class="row align-items-start p-3">
                <div class="col">
                <div class="card mx-auto my-3" style="width: 18rem; height:17rem">
                  <img src="https://media.istockphoto.com/id/2154117345/vector/mosquito-wire-screen-prevention-mosquito-bite.jpg?s=612x612&w=0&k=20&c=vtoyDZTi466JOth3rfgzBGZmLiw1dKKKkSiIyGd7cDI=" class="card-img-top border" alt="Window Screen" style="height: 10rem;">
                  <div class="card-body">
                    <h5 class="card-title">Use window screens</h5>
                  </div>
                </div>
                </div>

                <div class="col">
                  <div class="card mx-auto my-3" style="width: 18rem;height:17rem">
                  <img src="https://www.shutterstock.com/image-vector/vector-mosquito-control-products-repellent-600nw-2409530173.jpg" class="card-img-top border" alt="Repellent" style="height: 10rem;">
                  <div class="card-body">
                    <h5 class="card-title">Use mosquito repellents</h5>
                  </div>
                </div>
                </div>
              </div>
            </div>
            
          </div>
        </div>

        <div id="breeding">
            <!-- Breeding ground of Dengue -->
          <div class="container py-3">
            <div class="container py-3">
            <h2>Controlling mosquito breeding grounds</h2>
            <p class="px-3" style="text-align: justify;">Individuals who are infected for the second time are at greater risk of severe dengue. Severe dengue symptoms often come after the fever has gone away:</p>
            <!-- Card of control measure -->
            <div class="container text-center mx-auto">
              <div class="row align-items-start p-3">
                <div class="col">
                <div class="card mx-auto my-3" style="width: 18rem; height:17rem">
                  <img src="https://www.wikihow.com/images/thumb/7/7c/Remove-Sources-of-Standing-Water-Step-1.jpg/v4-460px-Remove-Sources-of-Standing-Water-Step-1.jpg" class="card-img-top" alt="Prevention Tip 1" style="height: 10rem;">
                  <div class="card-body">
                    <h5 class="card-title">Dispose stagnant water properly</h5>
                  </div>
                </div>
                </div>

                <div class="col">
                  <div class="card mx-auto my-3" style="width: 18rem;height:17rem">
                  <img src="https://sswm.info/sites/default/files/inline-images/CAWST%202009.%20Containers%20for%20safe%20storage%20of%20treated%20water_1.png" class="card-img-top" alt="Prevention Tip 2" style="height: 10rem;">
                  <div class="card-body">
                    <h5 class="card-title">Covering, emptying and cleaning domestic water storage containers on a weekly basis</h5>
                  </div>
                </div>
                </div>
              </div>

              <div class="row align-items-start p-3">
                <div class="col">
                <div class="card mx-auto my-3" style="width: 18rem; height:17rem">
                  <img src="https://cbx-prod.b-cdn.net/COLOURBOX64618652.jpg?width=800&height=800&quality=70" class="card-img-top border" alt="Prevention Tip 3" style="height: 10rem;">
                  <div class="card-body">
                    <h5 class="card-title">Applying appropriate insecticides to outdoor water storage containers</h5>
                  </div>
                </div>
                </div>

                <div class="col">
                  <div class="card mx-auto my-3" style="width: 18rem;height:17rem">
                  <img src="/resources/img/habitat.png" class="card-img-top border" alt="Presentation Tip 4" style="height: 10rem;">
                  <div class="card-body">
                    <h5 class="card-title">Removing artificial man-made habitats that can hold water</h5>
                  </div>
                </div>
                </div>
              </div>

              <div class="row align-items-start p-3">
                <div class="col">
                <div class="card mx-auto my-3" style="width: 18rem; height:17rem">
                  <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQpHHrdAoOfu4o9FdQHla2nT1qJYC-5Y8dTpQ&s" class="card-img-top border" alt="Prevention Tip 5" style="height: 10rem;">
                  <div class="card-body">
                    <h5 class="card-title">Introduce larvivorous fish (like guppies) into non-drinking water containers.</h5>
                  </div>
                </div>
                </div>

                <div class="col">
                  <div class="card mx-auto my-3" style="width: 18rem;height:17rem">
                  <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSp9CI6CrKlJr2DNEc5q-lYYT1xywU4bYoMig&s" class="card-img-top border" alt="Presentation Tip 6" style="height: 10rem;">
                  <div class="card-body">
                    <h5 class="card-title">Trim bushes and clear vegetation where mosquitoes can rest.</h5>
                  </div>
                </div>
                </div>
              </div>
            </div>
            
          </div>
        </div>

        <div id="community">
        <div class="container py-3">
            <h2>Community Involvement Tips </h2>
            <p class="px-3" style="text-align: justify;">The table displays a list of community involvement tips under each section </p>
            <!-- Table for community involvement tips -->
            <table class="table table-striped table-hover 
table-bordered p-3 m-3">
              <thead>
                <tr>
                  <th scope="col">Category</th>
                  <th scope="col">Tips</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th>Eductaion and Awareness</th>
                  <td class="p-2">
                    <ul>
                        <li>Participate in or organize Dengue community awareness campaigns</li>
                        <li>Share Dengue prevention information through social networks</li>
                        <li>Invite health officials or experts to speak about Dengue in an awareness event organized.</li>
                    </ul>
                  </td>
                </tr>
                <tr>
                  <th>Eliminating Mosquito Breeding Sites</th>
                  <td class="p-2">
                  <ul>
                        <li>Organize regular "clean-up drives" (gotong royong)</li>
                        <li>Conduct house-to-house checks (with permission)</li>
                        <li>Promote proper waste management</li>
                        <li>Implement a "check your 10" routine by encouring everyone to spend 10 minutes each week to inspect their surrounding for stagnant water</li>
                    </ul>
                  </td>
                </tr>
                <tr>
                  <th>Personal Protection</th>
                  <td class="p-2">
                  <ul>
                        <li>Promote the use of mosquito repellents</li>
                        <li>Encourage the wearing of protective clothing</li>
                        <li>Promote the use of mosquito nets</li>
                        <li>Advocate for window and door screens bu encouring household to install and maintain screens to prevengt mosquitoes from entering</li>
                    </ul>
                  </td>
                </tr>
                <tr>
                  <th>Early Detection and Reporting</th>
                  <td class="p-2">
                  <ul>
                        <li>Educate on dengue symptoms to ensure community know about the signs of dengue </li>
                        <li>Encourage prompt reporting of suspected cases to local health authorities to help in early intervention and prevent further spread.</li>
                    </ul>
                  </td>
                </tr>
                <tr>
                  <th>Collaboration and Advocacy</th>
                  <td class="p-2">
                    <ul>
                        <li>Work with local authorities to support their dengue prevention and control efforts.</li>
                        <li>Advocate for better infrastructure: If poor drainage or inadequate waste management contributes to mosquito breeding, collectively advocate for improvements with the local authorities.</li>
                        <li>Support local health initiatives by supporting any community-based dengue prevention programs organized by health authorities or NGOs.</li>
                    </ul>
                  </td>
                </tr>
              </tbody>
            </table>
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
      <img src="/resources/img/preventionbadge.png" class="img-fluid d-block mx-auto">
        <p class="text-center">You are now an Aedes Prevention & Control Warrior! Here is your badge.</p>
        
      </div>
      <div class="modal-footer">
        <p class="w-100">Would you like to proceed to Spot Aedes?</p>
        <form method="post">
          <button type="submit" class="btn btn-secondary"  name="buttonNo" data-bs-dismiss="modal" >No</button>
          <button type="submit" class="btn btn-primary" name="buttonYes" >Yes</button>
        </form>
        
      </div>
    </div>
  </div>
</div>

</div>
</div>

</main>
<?php include('footer.php'); ?>