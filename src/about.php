<!-- about.php -->
<?php include('navbar.php');?>

<?php include('fetchandgetdata.php');?>

<?php
if(array_key_exists("buttonYes",$_POST)) {
  addVistor('about');
  //header() :  send raw HTTP headers to the browser. It's often used for tasks like redirection, content type declaration, or cache control.
  header("Location: symptoms.php");
}
else if(array_key_exists("buttonNo",$_POST)) {
  addVistor('about');
  // header("Location: prevention.php");
}
?>

<main>

  <!-- Header [Picture +Table of Contents] -->
  <div class="container p-3">
    <div class="row align-items-start p-3">
      <div class="col-lg-8 col-md-12">
      <img src="/resources/img/aboutDengueHeader.png" class="img-fluid w-100 m-3 object-fit-contain"/>
      </div>
      <div class="col">
        <div class="card mx-auto my-3" style="width: 18rem;">
        <div class="card-body">
        <h5 class="card-title text-center"><?php echo htmlspecialchars(getCountbyBadge('about'));?> visitor(s) collected </h5>
            <img src="/resources/img/aboutbadge.png" class="img-fluid d-block mx-auto" style="height:13rem">
            <p class="text-center p-1">the Aedes Wikipedia Warrior Badge </p>

        </div>
        </div>
      </div>
    </div>

  
  <hr>
  <div class="row p-3" style="height: 100vh; overflow: hidden;">
    <div class="col-3" >
      <nav id="navbar-about" class="h-100 flex-column align-items-stretch pe-4 border-end position-sticky top-0">
        <h5>Table of Content</h5>
        <hr>
        <nav class="nav nav-pills flex-column">
          <a class="nav-link" href="#history">History of Dengue</a>
          <a class="nav-link" href="#spread">Transmission Mode</a>
          <a class="nav-link" href="#virus">Dengue virus (DENV)</a>
          <a class="nav-link" href="#lifecycle">Lifecycle of Aedes mosquitoes</a>
        </nav>
      </nav>
    </div>

    <div class="col-9 overflow-auto" id="main-content" style="height: 100vh;">
      <div data-bs-spy="scroll" data-bs-target="#navbar-about" data-bs-smooth-scroll="true" class="scrollspy-example-2" tabindex="0">
        <div id="#about">
          <!-- About Dengue Definition -->

          <div class="container-fluid p-3">
                <h1>About Dengue</h1>
                <p class="p-3" style="text-align: justify;">SayNoDengue is a website dedicated to raising awareness about Dengue Fever. We provide comprehensive information on Dengue from various angles, including what it is, its symptoms and diagnosis, prevention and control measures, and treatment and care.
                  Dengue, also known as break-bone fever, is a viral infection that spreads from mosquitoes to people, mostly in tropical and subtropical areas. It is not usually serious and often gets better on its own. Some people might get a more severe type of dengue, however, it is typically rare. 
                </p>
                <p class="px-3" style="text-align: justify;">
                  About half of the world’ population is now at risk of dengue with an estimated 100 to 400 million infections occurring each year. As of March 2023, dengue is endemic in more than 100 countries with cases reported in every continent with the exception of Antarctica. The most seriously affected areas include The Americas, Southeast Asia and the Western Pacific region. In general, areas where dengue is endemic have only one serotype of the virus in circulation. However, if the area has more than one serotype circulating the disease is considered hyderendemic. This increases the risk of severe disease on a second or subsequent infection. 
                </p>

              <div class="container-fluid p-3">
                <div class="row">
                  <img src="https://media.healthdirect.org.au/images/inline/original/dengue-fever-map-05bab7.jpg" class="w-75 mx-auto" alt="Dengue Fever Map" />
                </div>
                <div class="row">
                  <p class="text-center">
                    <i>Dengue Fever Map | Health Direct</i>
                  </p>
                </div>
              </div>
          </div>
        </div>

        <div id="history">
          <!-- History of Dengue -->
          <div class="container py-3">
            <h2>History of Dengue</h2>
            <p class="px-3" style="text-align: justify;">The below is a timeline of some important events related to Dengue. Click into each popover to find out what happened in that period of time !</p>
            <div class="container text-center p-5 bg-info-subtle" >
              <div class="row align-items-end py-3">
                <div class="col">
                <button type="button" class="btn btn-lg btn-info w-100" data-bs-toggle="popover" data-bs-title="Jin dynasty (266-420)" data-bs-content="first historical record of a case of probable dengue fever is in a Chinese medical encyclopedia referred to as “water poison” associated with flying insects." data-bs-placement="bottom">Jin dynasty (266-420)</button>
                </div>
                <div class="col">
                <button type="button" class="btn btn-lg btn-info w-100" data-bs-toggle="popover" data-bs-title="15th -19th century" data-bs-content="spread out of Africa due to slave trade and consequent expandion of international trading." data-bs-placement="bottom">15th -19th century</button>
                </div>
                <div class="col">
                <button type="button" class="btn btn-lg btn-info w-100" data-bs-toggle="popover" data-bs-title="17th century" data-bs-content="descriptions of epidemics of dengue-like illness" data-bs-placement="bottom">17th century</button>
                </div>
                <div class="col">
                <button type="button" class="btn btn-lg btn-info w-100" data-bs-toggle="popover" data-bs-title="18th century" data-bs-content="epidemics caused by dengue in Jakarta, Cairo, and Philadelphia" data-bs-placement="bottom">18th century</button>
                </div>
                <div class="col">
                <button type="button" class="btn btn-lg btn-info w-100" data-bs-toggle="popover" data-bs-title="19th & early 20th century" data-bs-content="assumed that dengue was constantly present in many tropical urban centres" data-bs-placement="bottom">19th & early 20th century</button>
                </div>
              </div>
            <hr>
            <br>
            <br>
            <p class="text-center">------ Timeline of the History of Dengue -----> </p>
            <br>
            <br>
            <hr>
  
              <div class="row align-items-start p-3">
                <div class="col">
                  <button type="button" class="btn btn-lg btn-info w-100" data-bs-toggle="popover" data-bs-title="1950" data-bs-content="the Aedes mosquito had been eradicated in Central & South America" data-bs-placement="top">1950</button>
                </div>
                <div class="col">
                  <button type="button" class="btn btn-lg btn-info w-100" data-bs-toggle="popover" data-bs-title="1953" data-bs-content="Severe hemorrhagic form of the disease was first reported in the Philippines" data-bs-placement="top">1953</button>
                </div>
                <div class="col">
                  <button type="button" class="btn btn-lg btn-info w-100" data-bs-toggle="popover" data-bs-title="1970" data-bs-content="Dengue have been recognised as a major cause of child mortality in Southeast Asia. Eradication program in Central and South America has been discontinued" data-bs-placement="top">1970</button>
                </div>
                <div class="col">
                  <button type="button" class="btn btn-lg btn-info w-100" data-bs-toggle="popover" data-bs-title="1980" data-bs-content="Dengue reestablished itself and become hyperendemic that cause significant epidemic in Central and South America" data-bs-placement="top">1980</button>
                </div>
                <div class="col">
                  <button type="button" class="btn btn-lg btn-info w-100 " data-bs-toggle="popover" data-bs-title="21st century" data-bs-content="Dengue increase in prevalence as mosquito vector expands partly due to continuation of urbanisation and impact of a warmer climate." data-bs-placement="top">21st century</button>
                </div>
              </div>

            </div>
            
              

          </div>
        </div>
        <div id="spread">
          <div class="container py-3">
            <!-- Transmission Mode -->
            <h2>How it spreads?</h2>
            <p class="px-3" style="text-align: justify;">Dengue is primarily spread to humans through the bites of infected female Aedes mosquitoes, mainly Aedes aegypti and to a lesser extent, Aedes albopictus.</p>
            <div class="container-fluid p-3">
                <div class="row">
                  <img src="https://www.isglobal.org/documents/10179/5263429/Aedes+grande+blog/7d724aea-8c34-40ea-99e2-d26ccc773193?t=1471353020000" class="w-75 mx-auto" alt="Types of Mosquito that cause Dengue" />
                </div>
                <div class="row">
                  <p class="text-center">
                    <i>Aedes Type | ISGlobal</i>
                  </p>
                </div>
            </div>
              <h5>Transmission Mode</h5>

              <div class="accordion" id="accordionExample">
                <div class="accordion-item">
                  <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                    Transmission through the infected female mosquito bite: 
                    </button>
                  </h2>
                  <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                      <ul>
                        <li>Dengue is mainly spread to humans through the bite of infected female Aedes aegypti mosquitoes.</li>
                        <li>Other Aedes species can transmit dengue, but Aedes aegypti is the primary vector.</li>
                        <li>In Europe in 2023, there was a surge in local dengue transmission by Aedes albopictus (tiger mosquito).</li>
                        <li>After a mosquito bites an infected person, the virus replicates in its midgut and then moves to the salivary glands.</li>
                        <li>The time from virus ingestion to transmission capability in the mosquito is the extrinsic incubation period (EIP), typically 8–12 days at 25–28°C.</li>
                        <li>The EIP can be influenced by:
                          <ol>
                            <li>Ambient temperature fluctuations</li>
                            <li>Dengue virus genotype</li>
                            <li>Initial viral concentration in the mosquito</li>
                          </ol>
                        </li>
                        <li>Once infectious, a mosquito can transmit the virus for its entire lifespan.</li>
                      </ul>
                  </div>
                </div>
                </div>
                <div class="accordion-item">
                  <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                    Human-to-mosquito transmission
                    </button>
                  </h2>
                  <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                      <ul>
                        <li>Mosquitoes can get infected with the dengue virus by biting people who have the virus in their blood (viremic).</li>
                        <li>Viremic individuals can be:
                          <ol>
                            <li>Symptomatic (showing dengue illness)</li>
                            <li>Pre-symptomatic (before showing symptoms)</li>
                            <li>Asymptomatic (showing no symptoms)</li>
                          </ol>
                        </li>
                        <li>A person can transmit the virus to mosquitoes for up to 2 days before symptoms start and up to 2 days after their fever goes away.</li>
                        <li>The risk of a mosquito becoming infected increases when the person has:
                          <ol>
                            <li>High levels of virus in their blood (high viremia)</li>
                            <li>High fever</li>
                          </ol>
                        </li>
                        <li>Conversely, high levels of dengue-specific antibodies in a person's blood decrease the risk of mosquito infection.</li>
                        <li>Most people are viremic for about 4–5 days, but it can last up to 12 days.</li>
                      </ul>

                  </div>
                </div>
                </div>
                <div class="accordion-item">
                  <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                    Maternal transmission 
                    </button>
                  </h2>
                  <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                      <ul>
                        <li>The main way dengue spreads between people is through mosquito bites.</li>
                        <li>However, there's evidence suggesting the possibility of maternal transmission, where a pregnant mother can pass the virus to her baby.</li>
                        <li>Despite this possibility, the rates of vertical transmission (mother to baby) appear to be low.</li>
                        <li>The risk of vertical transmission seems to be related to when the mother gets the dengue infection during her pregnancy.</li>
                        <li>If a pregnant woman has a dengue infection, her baby may be at risk for:
                          <ol>
                            <li>Pre-term birth</li>
                            <li>Low birthweight</li>
                            <li>Fetal distress</li>
                          </ol>
                        </li>
                      </ul>
                    </div>
                  </div>
                </div>

                <div class="accordion-item">
                  <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                    Other transmission modes
                    </button>
                  </h2>
                  <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                      <ul>
                        <li>
                          <ol>
                            <li>Blood products</li>
                            <li>Organ donation</li>
                            <li>Blood transfusions</li>
                          </ol>
                        </li>
                        <li>There have also been documented cases of transovarial transmission in mosquitoes, where an infected female mosquito can pass the virus to her eggs.</li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>


            </div>
        </div>

        <div id="virus">
          <div class="container py-3">
            <!-- Dengue Virus (DENV) -->
            <h2>Dengue virus (DENV) </h2>
            <p class="px-3" style="text-align: justify;">DENV is an RNA virus of the family Flaviviridae; genus Flavivirus. DENV genome contains about 11,000 nucleotides ,which code for the three structural protein molecules (C, prM and E) that are essential for forming virus particles and 7 other protein molecules for replication of the virus. </p>

            <table class="table table-striped table-hover 
table-bordered caption-top p-3 m-3">
              <caption><strong>4 confirmed strains of the virus(serotypes) that differ based on their antigenicity: </strong></caption>
              <thead>
                <tr>
                  <th scope="col">Dengue Virus Type</th>
                  <th scope="col">Description</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>DENV-1</td>
                  <td><ul>
                    <li>Found in Southeast Asia, Central America and Africa in 1970</li>
                    <li>Found in Southeast Asia, Central America and Africa in 2004</li>
                  </ul></td>
                </tr>
                <tr>
                  <td>DENV-2</td>
                  <td><ul>
                    <li>Found in Southeast Asia, Central America and Africa in 1970</li>
                    <li>Found in Southeast Asia, Central America and Africa in 2004</li>
                    <li>associated with more severe forms of dengue</li>
                  </ul></td>
                </tr>
                <tr>
                  <td>DENV-3</td>
                  <td><ul>
                    <li>Found in Southeast Asiain 1970</li>
                    <li>Found in Southeast Asia, Central America and Africa in 2004</li>
                  </ul></td>
                </tr>
                <tr>
                  <td>DENV-4</td>
                  <td><ul>
                    <li>Found in Southeast Asia in 1970</li>
                    <li>Found in Southeast Asia, Central America and Africa in 2004</li>
                    <li>may be less recognized in some regions.</li>
                  </ul></td>
                </tr>
              </tbody>
            </table>
            <p class="px-3 pt-3" style="text-align: justify;">After recovering from a dengue infection with one serotype, a person gains immunity specifically against that serotype.
            There is a temporary period of protection (two to three months) against the other three dengue serotypes immediately following the first infection.
            This protection is not long-lasting, and after this short period, a person can be infected by any of the remaining three serotypes.Importantly, subsequent dengue infections are associated with a higher risk of developing severe dengue illnesses compared to first-time infections.
            </p>
          </div>
        </div>
        <div id="lifecycle">
        <div class="container py-3">
          <!-- Licycle of an Aedes mosquito -->
          <h2>Lifecycle of an Aedes moquito</h2>
          <p class="px-3" style="text-align: justify;">The lifecycle of the Aedes mosquite normally range from 10 to 12 days. The figure shows the whole lifecycle of an Aedes mosquito.</p>

          <div class="container-fluid p-3">
                <div class="row">
                  <img src="https://www.cdc.gov/mosquitoes/images/Aedes-life-cycle.jpg " class="w-75 mx-auto" alt="Lifecycle of an Aedes mosquito" />
                </div>
                <div class="row">
                  <p class="text-center">
                  <i>Lifecycle of an Aedes mosquito | Centers for Disease Control and Prevention</i>
                  </p>
                </div>
            </div>

            <p class="px-3" style="text-align: justify;">The below is a video that shows user the lifecycle of an Aedes mosquito within 3 minutes. Feel free to watch the video for a better understanding.</p>

            <div class="container-fluid p-3">
                <div class="row">
                <iframe width="560" height="500" src="https://www.youtube.com/embed/xgGE_Q5qsoc?si=i_Sv3RbCGUmfJiWn" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen class="w-75 mx-auto"></iframe>
                </div>
                <div class="row">
                  <p class="text-center">
                  <i>Lifecycle of an Aedes mosquito | SC Johnsons</i>
                  </p>
                </div>
            </div>

            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>

        </div>  
      </div>
    </div>
    </div>
</div>

<div class="modal" id="scrollModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Congratulations</h5>
      </div>
      <div class="modal-body">
      <img src="/resources/img/aboutbadge.png" class="img-fluid d-block mx-auto">
        <p class="text-center">You are now an Aedes Wikipedia Warrior! Here is your badge.</p>
        
      </div>
      <div class="modal-footer">
        <p class="w-100">Would you like to proceed to Symptoms & Diagnosis?</p>
        <form method="post">
          <button type="submit" class="btn btn-secondary"  name="buttonNo" data-bs-dismiss="modal">No</button>
          <button type="submit" class="btn btn-primary" name="buttonYes" >Yes</button>
        </form>
        
      </div>
    </div>
  </div>
</div>


</div>


</main>

<?php include('footer.php'); ?>