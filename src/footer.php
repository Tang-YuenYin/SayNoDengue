<!-- footer.php -->
 <!-- Footer -->
 <footer class="bg-info-subtle p-3">
        <div class="container-fluid " style="word-wrap: break-word;">
            <div class="row">
              <div class="col-4 ">
                <p><strong><big>SayNoDengue</big></strong> <br>
                    WIE2002 Open Source Programming<br>
                    Assignment 1<br>
                    Arthur : Tang Yuen Yin [22004775]
                </p>
                
              </div>
              
              <div class="col-3">
                <strong style="word-wrap: break-word;"><big>Language / Framework used:</big></strong>
                <ul>
                    <li>HTML</li>
                    <li>Bootstrap</li>
                    <li>CSS</li>
                    <li>JavaScript</li>
                    <li>PHP</li>
                </ul>
              </div>
              <div class="col-5">
                <strong><big>Reference:</big></strong>
                <ol style="word-wrap: break-word;">
                    <li><a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10843316/">NIH | The Effect of Community-Based Intervention on Dengue Awareness and Prevention Among Poor Urban Communities in Delhi, India</a> </li>
                    <li><a href="https://www.who.int/news-room/fact-sheets/detail/dengue-and-severe-dengue#:~:text=Dengue%20(break%2Dbone%20fever),aches%2C%20nausea%2C%20and%20rash.">WHO | Dengue and severe dengue</a></li>
                    <li><a href="https://en.wikipedia.org/wiki/Dengue_fever">Wikipedia | Dengue Fever</a></li>
                    <li><a href="https://www.ncbi.nlm.nih.gov/books/NBK430732/">NIH | Dengue Fever</a></li>
                    <li><a href="https://www.nhs.uk/conditions/dengue/">NHS | Dengue</a></li>
                    <li><a href="https://www.nature.com/scitable/topicpage/dengue-viruses-22400925/#:~:text=Dengue%20infections%20are%20caused%20by,dengue%20viruses%20first%20come%20from?">Nature Education | Dengue Viruses</a></li>
                </ol>
              </div>
            </div>
          </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>

    <script>
    const popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]')
    const popoverList = [...popoverTriggerList].map(popoverTriggerEl => new bootstrap.Popover(popoverTriggerEl))
    </script>

    <script>
      document.addEventListener("DOMContentLoaded", function () {
        const content = document.getElementById("main-content");
        const modalElement = document.getElementById("scrollModal");
        const modal = new bootstrap.Modal(modalElement);
        let shown = false;

        content.addEventListener("scroll", () => {
          if (!shown && content.scrollTop + content.clientHeight >= content.scrollHeight - 5) {
            shown = true;
            modal.show();
          }
        });
      });
    </script>



  </body>
</html>