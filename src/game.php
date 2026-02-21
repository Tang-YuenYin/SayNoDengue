<!-- Game.php -->
<?php include('navbar.php');?>

<?php include('fetchandgetdata.php');?>

<?php 
$questions=[
    [
        //Section1
        'question' => 'Where is Aedes Larvea hiding?',
        'options' => ['The stagnant water in the pail', 'The dirty window pane', 'The aleeping cat'],
        'correct_answer' => 'The stagnant water in the pail'
    ],
    [
        'question' => 'What power should we use?',
        'options' => ['Pour the water and cover the pail', 'Wipe the window pane', 'Pat the sleeping cat'],
        'correct_answer' => 'Pour the water and cover the pail'
    ],
    //Section2
    [
        'question' => 'Where is Aedes Larvea hiding?',
        'options' => ['The happy bee', 'The fertilizer', 'The flower pot with water in its tray'],
        'correct_answer' => 'The flower pot with water in its tray'
    ],
    [
        'question' => 'What power should we use?',
        'options' => ['Take picture of the bee', 'Pour the water in the tray and put insecticide in the newly filled water', 'Spray fertilizer'],
        'correct_answer' => 'Pour the water in the tray and put insecticide in the newly filled water'
    ],
    //Section3 
    [
        'question' => 'Where is Aedes Larvea hiding?',
        'options' => ['The broom', 'The rubish bin', 'The tire with accumulated water'],
        'correct_answer' => 'The tire with accumulated water'
    ],
    [
        'question' => 'What power should we use?',
        'options' => ['Arrange the rubish', 'Sweep the floor', 'Pour the water in the tire and reuse the tire as a flower pot'],
        'correct_answer' => 'Pour the water in the tire and reuse the tire as a flower pot'
    ]
];

?>

<main>
    <div class="container">

    <div class="row align-items-start p-3">
      <div class="col-lg-8 col-md-12">
      <img src="/resources/img/spotheader.png" class="img-fluid w-100 m-3 object-fit-contain"/>
      </div>
      <div class="col">
        <div class="card mx-auto my-3" style="width: 18rem;">
        <div class="card-body">
        <h5 class="card-title text-center"><?php echo htmlspecialchars(getCountbyBadge('game'));?> visitor(s) collected </h5>
            <img src="/resources/img/spotaedesbadge.png" class="img-fluid d-block mx-auto" style="height:13rem">
            <p class="text-center p-1">the Aedes Terminator Warrior Badge </p>

        </div>
        </div>
      </div>
    </div>

    <h1 class="text-center">Spot Aedes!</h1>

    <!-- Intro to Game -->
    <div class="container-fluid p-3">
        <div class="row p-3 bg-info-subtle">
            <h5 class="px-3" style="text-align: justify;">
                Aedes Warrior is on the rescue. Aedes Warrior have detected something fishy in his radar. He detected Aedes Larvea, the prove of Aedes Kings influence around this house in front him.He needs to help this house before it is too late. 
                Unfortunately, his Aedes Larvea precision locator have been damaged in the last battle with the Aedes King. 
                He needs your help to figure out where are the Aedes Larvea are hiding. 
                With your intelligence, he also wants you to identify what super power should he use 
                to stop Aedes King's power from invading this house. Let's go !
</h5>
        </div>
        <div class="row">
            <img src="/resources/img/game1.gif" class="w-75 mx-auto p-3" alt="Dengue Warrior Story" />
        </div>
    </div>

    <hr>
    <form method="POST">
    <div class="container-fluid p-3">
        <div class="row p-3 bg-info-subtle">
            <h5 class="px-3" style="text-align: justify;">
                The radar have guided him to this corner of the house. It have reach its limit of tracking. Now, Aedes Warrrior needs your help to find out where Aedes Larvea is hiding
</h5>
        </div>
        <div class="row">
            <img src="/resources/img/game2.gif" class="w-75 mx-auto p-3" alt="Corner with water pails" />
        </div>

        <!-- Questions -->
        <div class="row mx-auto">
            <div class="col-lg-6 col-md-6 p-3 bg-info">
            <h6>Where is Aedes Larvea hiding?</h6>
            <div class="form-check">
            <input class="form-check-input" type="radio" name="radioDefault1" id="radioDefault1" value="The stagnant water in the pail">
            <label class="form-check-label" for="radioDefault1">
            The stagnant water in the pail
            </label>
            </div>
            <div class="form-check">
            <input class="form-check-input" type="radio" name="radioDefault1" id="radioDefault2" value=" The dirty window pane">
            <label class="form-check-label" for="radioDefault2">
            The dirty window pane
            </label>
            </div>
            <div class="form-check">
            <input class="form-check-input" type="radio" name="radioDefault1" id="radioDefault3" value="The sleeping cat">
            <label class="form-check-label" for="radioDefault3">
            The sleeping cat
            </label>
            </div>
            </div>
            <div class="col-lg-6 col-md-6 p-3 bg-info">
            <h6>What power should we use</h6>
            <div class="form-check">
            <input class="form-check-input" type="radio" name="radioDefault2" id="radioDefault4" value="Pour the water and cover the pail">
            <label class="form-check-label" for="radioDefault4">
            Pour the water and cover the pail
            </label>
            </div>
            <div class="form-check">
            <input class="form-check-input" type="radio" name="radioDefault2" id="radioDefault5" value="Wipe the window pane">
            <label class="form-check-label" for="radioDefault5">
            Wipe the window pane
            </label>
            </div>
            <div class="form-check">
            <input class="form-check-input" type="radio" name="radioDefault2" id="radioDefault6" value="Pat the sleeping cat">
            <label class="form-check-label" for="radioDefault6">
            Pat the sleeping cat
            </label>
            </div>
            </div>
         </div>
                 
    </div>
    <hr>

    <div class="container-fluid p-3">
        <div class="row p-3 bg-info-subtle">
            <h5 class="px-3" style="text-align: justify;">
                Di De ! Di De! "The radar is beeping again. There must be still Aedes Larvea hiding somewhere! " says Aedes Warrior. I guess its here, please help me to find him again! Our mission is to not leave any Larvea behind!
</h5>
        </div>
        <div class="row">
            <img src="/resources/img/game3.gif" class="w-75 mx-auto p-3" alt="Corner with water pails" />
        </div>

        <!-- Questions -->

    <div class="row mx-auto">
            <div class="col-lg-6 col-md-6 p-3 bg-info">
            <h6>Where is Aedes Larvea hiding?</h6>
            <div class="form-check">
            <input class="form-check-input" type="radio" name="radioDefault3" id="radioDefault7" value="The happy bee">
            <label class="form-check-label" for="radioDefault7">
            The happy bee
            </label>
            </div>
            <div class="form-check">
            <input class="form-check-input" type="radio" name="radioDefault3" id="radioDefault8" value="The fertilizer">
            <label class="form-check-label" for="radioDefault8">
            The fertilizer
            </label>
            </div>
            <div class="form-check">
            <input class="form-check-input" type="radio" name="radioDefault3" id="radioDefault9" value="The flower pot with water in its tray">
            <label class="form-check-label" for="radioDefault9">
            The flower pot with water in its tray
            </label>
            </div>
            </div>
            <div class="col-lg-6 col-md-6 p-3 bg-info">
            <h6>What power should we use</h6>
            <div class="form-check">
            <input class="form-check-input" type="radio" name="radioDefault4" id="radioDefault10" value="Take picture of the bee">
            <label class="form-check-label" for="radioDefault10">
            Take picture of the bee
            </label>
            </div>
            <div class="form-check">
            <input class="form-check-input" type="radio" name="radioDefault4" id="radioDefault11" value="Pour the water in the tray and put insecticide in the newly filled water">
            <label class="form-check-label" for="radioDefault11">
            Pour the water in the tray and put insecticide in the newly filled water
            </label>
            </div>
            <div class="form-check">
            <input class="form-check-input" type="radio" name="radioDefault4" id="radioDefault12" value="Spray fertilizer">
            <label class="form-check-label" for="radioDefault12">
            Spray fertilizer
            </label>
            </div>
            </div>
         </div>

    <hr>

    <div class="container-fluid p-3">
        <div class="row p-3 bg-info-subtle">
            <h5 class="px-3" style="text-align: justify;">
                "The radar is still beeping but the sound is fading. I bet there is one more Aedes Larvea left! " says Aedes Warrior. Let's get the last one
</h5>
        </div>
        <div class="row">
            <img src="/resources/img/game4.gif" class="w-75 mx-auto p-3" alt="Corner with water pails" />
        </div>

        <!-- Questions -->
        <div class="row mx-auto">
            <div class="col-lg-6 col-md-6 p-3 bg-info">
            <h6>Where is Aedes Larvea hiding?</h6>
            <div class="form-check">
            <input class="form-check-input" type="radio" name="radioDefault5" id="radioDefault13" value="The broom">
            <label class="form-check-label" for="radioDefault13">
            The broom
            </label>
            </div>
            <div class="form-check">
            <input class="form-check-input" type="radio" name="radioDefault5" id="radioDefault14" value="The rubish bin">
            <label class="form-check-label" for="radioDefault14">
                The rubbish bin
            </label>
            </div>
            <div class="form-check">
            <input class="form-check-input" type="radio" name="radioDefault5" id="radioDefault15" value="The tire with accumulated water">
            <label class="form-check-label" for="radioDefault15">
            The tire with accumulated water
            </label>
            </div>
            </div>
            <div class="col-lg-6 col-md-6 p-3 bg-info">
            <h6>What power should we use</h6>
            <div class="form-check">
            <input class="form-check-input" type="radio" name="radioDefault6" id="radioDefault16" value="Arrange the rubish">
            <label class="form-check-label" for="radioDefault16">
            Arrange the rubish
            </label>
            </div>
            <div class="form-check">
            <input class="form-check-input" type="radio" name="radioDefault6" id="radioDefault17" value="Sweep the floor">
            <label class="form-check-label" for="radioDefault17">
            Sweep the floor
            </label>
            </div>
            <div class="form-check">
            <input class="form-check-input" type="radio" name="radioDefault6" id="radioDefault18" value="Pour the water in the tire and reuse the tire as a flower pot">
            <label class="form-check-label" for="radioDefault18">
            Pour the water in the tire and reuse the tire as a flower pot
            </label>
            </div>
            </div>
         </div> 
        </div>

        <button type="submit" class="btn btn-primary d-block mx-auto p-3 my-3">Submit</button>
    </form>

    </div>
</main>

<?php
    if($_SERVER["REQUEST_METHOD"]=="POST"){
        $Q1 = isset($_POST['radioDefault1']) ? trim($_POST['radioDefault1']) : '';
        $Q2 = isset($_POST['radioDefault2']) ? trim($_POST['radioDefault2']) : '';
        $Q3 = isset($_POST['radioDefault3']) ? trim($_POST['radioDefault3']) : '';
        $Q4 = isset($_POST['radioDefault4']) ? trim($_POST['radioDefault4']) : '';
        $Q5 = isset($_POST['radioDefault5']) ? trim($_POST['radioDefault5']) : '';
        $Q6 = isset($_POST['radioDefault6']) ? trim($_POST['radioDefault6']) : '';

        $correct=0;

        if($Q1==='The stagnant water in the pail'){
            $correct+= 1;
        }
        if($Q2=== 'Pour the water and cover the pail'){
            $correct+= 1;
        }
        if($Q3=== 'The flower pot with water in its tray'){
            $correct+= 1;
        }
        if($Q4=== 'Pour the water in the tray and put insecticide in the newly filled water'){
            $correct+= 1;
        }
        if($Q5=== 'The tire with accumulated water'){
            $correct+= 1;
        }
        if($Q6=== 'Pour the water in the tire and reuse the tire as a flower pot'){
            $correct+= 1;
        }

        if($correct===6){
            $correct= 0;
            addVistor('game');
            $modal='<div class="modal" id="winModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Yay! The house is safe from Aedes King.</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <img src="/resources/img/spotaedesbadge.png" class="img-fluid d-block mx-auto">
        <p class="text-center">Here is a Aedes Terminator Warrior Badge as a token of appreciation. Thank you and I hope to see you again. </p>
        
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
    var myModal = new bootstrap.Modal(document.getElementById("winModal"));
    myModal.show();
</script>';

        }else{
            $correct=0;
            $modal='<div class="modal" id="loseModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Oh, no! Aedes King has invaded this house</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <img src="/resources/img/lose.png" class="img-fluid d-block mx-auto">
        <p class="text-center"> Please try again to safe the house. </p>
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>';
        
echo $modal;
echo ' <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
<script>
    var myModal = new bootstrap.Modal(document.getElementById("loseModal"));
    myModal.show();
</script>';
        }

    }
?>

<?php include('footer.php'); ?>
