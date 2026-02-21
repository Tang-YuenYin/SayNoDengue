<?php
function getCountbyBadge($badge) {
  $myfile = fopen("../resources/file/badgeHolderCount.txt", "r") or die("Unable to open file!");
  $count=0;

  if ($myfile) {
    // read a file line by line
    while (($line = fgets($myfile)) !== false) {
        // Split each line by the comma ; trim remove space start and end
        $data = explode(',', trim($line));

        // Check if the line has the expected two parts (badge, count)
        if (count($data) === 2) {
            $name = trim($data[0]);
            $currentCount = trim($data[1]);


            // Check if the current badge name matches the one we're looking for
            if ($name === $badge) {
                $count = intval($currentCount); // Convert count to integer
                break; // Exit the loop once the badge is found
            }
        }
    }
    fclose($myfile);

    if ($count !== 0) {
        return $count;
    } else {
        return "No";
    }

} else {
    return "Unable to open file!"; // The die() would have already handled this, but for completeness
}
}

function addVistor($badge) {
  $filename = "../resources/file/badgeHolderCount.txt";
  $lines = file($filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
  $updated = false;

  if ($lines === false) {
      return "Error: Could not read the file.";
  }

  $newLines = [];
  foreach ($lines as $line) {
      $data = explode(',', trim($line));
      if (count($data) === 2) {
          $name = trim($data[0]);
          $currentCount = trim($data[1]);

          if ($name === $badge) {
              $newCount = intval($currentCount) + 1;
              $newLines[] = $name . "," . $newCount; // This line creates the replacement
              $updated = true;
          } else {
              $newLines[] = $line; // Keep other lines as they are
          }
      } else {
          $newLines[] = $line; // Keep lines with unexpected format
      }
  }

  if ($updated) {
      file_put_contents($filename, implode("\n", $newLines) . "\n"); // This overwrites the file
      return True;
  } else {
      return False;
  }
}

function getTotalCase(){
    $myfile = fopen("../resources/file/caseCount.txt", "r") or die("Unable to open file!");
    $count=0;

    if ($myfile) {
    // read a file line by line
        while (($line = fgets($myfile)) !== false) {
            // Split each line by the comma ; trim remove space start and end
            $data = explode(',', trim($line));

            // Check if the line has the expected two parts (badge, count)
        if (count($data) === 2) {
            $name = trim($data[0]);
            $currentCount = trim($data[1]);


            // Check if the current badge name matches the one we're looking for
            if ($name === 'total') {
                $count = intval($currentCount); // Convert count to integer
                break; // Exit the loop once the badge is found
            }
        }
    }
    fclose($myfile);

    if ($count !== 0) {
        return $count;
    } else {
        return "No";
    }

} else {
    return "Unable to open file!"; // The die() would have already handled this, but for completeness
}
}

function getTop3(){
    $myfile = fopen("../resources/file/caseCount.txt", "r") or die("Unable to open file!");
    $caseCounts = [];


    if ($myfile) {
    // read a file line by line
        while (($line = fgets($myfile)) !== false) {
            // Split each line by the comma ; trim remove space start and end
            $data = explode(',', trim($line));

            // Check if the line has the expected two parts (badge, count)
        if (count($data) === 2) {
            $cityName = trim($data[0]);
            $caseCount = trim($data[1]);
            if($cityName!='total'&& $cityName!= 'city') {
                $caseCounts[$cityName] = $caseCount;
            }

        }
    }
    fclose($myfile);

    //use arsort = sorts the associative array  by its values in reverse order, while maintaining the association between the keys  and the value
    arsort($caseCounts);

    $top3Data=array_slice($caseCounts,0,3,true) ; // The 'true' argument preserves keys

    $content = "";
    foreach ($top3Data as $city => $count) {
        $content .= "<tr><td>" . htmlspecialchars($city) . "</td><td>" . htmlspecialchars($count) . "</td></tr>";
    }
    
    echo $content;




} else {
    return "Unable to open file!"; // The die() would have already handled this, but for completeness
}

}

?>

