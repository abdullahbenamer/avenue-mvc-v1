<?php
// Instructor Contract
 ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
       <link rel="shortcut icon" href="icon.ico" type="image/x-icon" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <!--<link rel="stylesheet" href="resources/styles.css">-->
     <link rel="stylesheet" href="styles.css">

      <title>CONTRACT</title>
</head>

<body>
    <header>
    <nav class="nav-links">
            <ul>
                <li><a href="../index.php">HOME <i class="fa-solid fa-home fa-1x"></i></a></li>
                <!--<li id="login"><a href="../login.php">Login</a></li>-->
                <li id="logout"><a href="../logout.php">logout</a></li>
                            </ul>
        </nav>

        <!-- Responsive navbar -->
        <div id="hamburger-icon" onclick="toggleMobileMenu(this)">
            <div class="bar1"></div>
            <div class="bar2"></div>
            <div class="bar3"></div>
            <ul class="mobile-menu">
                <li><a href="../index.php">Home</a></li>
                <!--<li id="login"><a href="../login.php">Login</a></li>-->
                <li id="logout"><a href="../logout.php">Logout</a></li>
                

            </ul>
        </div>  <!-- End of responsive navbar -->
    </header>

    <div><a href="index.php">
            <img src="../resources/logo.png" alt="AVENUE INTERNATIONAL"></a></div>
<title><?= $instructor ?>-<?= $contract_date ?>-<?= substr($course, 0, 30) ?></title>
  <style>
    body {
      font-family: Arial, Serif;
      background-color: #fff;
      color: #222;
      padding: 50px;
      max-width: 800px;
      margin: auto;
    }

    h2 {
      text-align: center;
      color: #C70607;
    }

    h3 {
      color: #444;
      margin-top: 30px;
    }

    p {
      text-align: justify;
      line-height: 1.6;
    }

    .signature-block {
      margin-top: 40px;
    }

    .signature-block p {
      margin-bottom: 40px;
    }

    .print-button {
      position: fixed;
      top: 10px;
      right: 10px;
      background-color: #C70607;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }

    .print-button:hover {
      background-color: #A70607;
    }

    @media print {
      #printButton {
        display: none;
      }
    }
  </style>
</head>
<body>
  <div>
    <img src="../resources/logo.png" width="300px" alt="AVENUE INTERNATIONAL">
  </div>
  <button class="print-button" id="printButton" onclick="window.print()">Print Contract</button>

  <h2>INSTRUCTOR CONTRACT AGREEMENT</h2>

  <p>This Agreement is made and entered into on the <strong><?= $contract_date ?></strong> by and between AVENUE INTERNATIONAL LLC FZ, with its principal office located at DUBAI, UAE, and THE INSTRUCTOR <strong><?= $instructor ?></strong>, located in <strong><?= strtoupper($location) ?></strong>.</p>

  <h3>ARTICLE 1: SUBJECT OF THE CONTRACT</h3>
  <p>The Trainer agrees to provide the training course under the Title: <strong><?= strtoupper($course) ?></strong> in accordance with the curriculum, materials, and schedule specified by the Company...</p>

  <h3>ARTICLE 2: NON-SOLICITATION OF TRAINEES</h3>
  <p>The Trainer agrees not to engage directly with the trainees participating in the training courses organized by the Company for any commercial or personal purposes...</p>

  <h3>ARTICLE 3: TRAINEE EVALUATION</h3>
  <p>The Trainer agrees to conduct evaluations of the trainees both before and after the training course...</p>

  <h3>ARTICLE 4: RATE</h3>
  <p>The parties agree that the Trainer’s fee will be <strong>$<?= $rate ?></strong> per day of training. The end date of training will be on <strong><?= $end_date ?></strong>.</p>

  <h3>ARTICLE 5: PAYMENT TERMS</h3>
  <p>Payments will be made promptly upon availability of cash and upon the customer's commitment to pay.</p>

  <h3>ARTICLE 6: INTELLECTUAL PROPERTY RIGHTS</h3>
  <p>If the Company provides more than one training session, all training materials... will become the property of the Company.</p>

  <h3>ARTICLE 7: BRANDING</h3>
  <p>The Trainer agrees to prepare all scientific and training materials in accordance with the Company’s branding identity...</p>

  <h3>ARTICLE 8: CONFIDENTIALITY</h3>
  <p>The Trainer agrees to maintain the confidentiality of all information obtained from the Company...</p>

  <h3>ARTICLE 9: COMPLIANCE WITH LAWS</h3>
  <p>The Trainer agrees to comply with all applicable laws and regulations...</p>

  <h3>ARTICLE 10: INSURANCE</h3>
  <p>The Trainer agrees to maintain adequate insurance coverage for any liabilities that may arise...</p>

  <h3>ARTICLE 11: INDEMNIFICATION</h3>
  <p>The Trainer agrees to indemnify and hold harmless the Company from any and all claims...</p>

  <h3>ARTICLE 12: INDEPENDENT CONTRACTOR</h3>
  <p>The Trainer acknowledges that they are an independent contractor and not an employee of the Company...</p>

  <h3>ARTICLE 13: TERMINATION</h3>
  <p>This contract begins on the date of signing and continues until the completion of the training course...</p>

  <h3>ARTICLE 14: GOVERNING LAW</h3>
  <p>This contract shall be governed by and construed in accordance with the laws of United Arab Emirates.</p>

  <h3>ARTICLE 15: DISPUTE RESOLUTION</h3>
  <p>In the event of any dispute arising out of or in connection with this contract, the parties agree to resolve the dispute through informal negotiations and mediation before legal action.</p>

  <h3>ARTICLE 16: ENTIRE AGREEMENT</h3>
  <p>This contract constitutes the entire agreement between the parties and supersedes all prior agreements and understandings.</p>

  <h3>ARTICLE 17: AMENDMENTS</h3>
  <p>This contract may only be amended or modified by a written agreement signed by both parties.</p>

  <div class="signature-block">
    <p><strong>AVENUE INTERNATIONAL</strong><br>
    Name: OSAMA ELFEITORI<br>
    Title: CEO<br>
    <div style="display: inline-flex; align-items: top;">Signature: <img src="osama_signature_light.png" width="150px"></div><br>
    Date: <?= $contract_date ?></p>
    <hr>
    <p><strong>INSTRUCTOR</strong><br>
    Name: <?= strtoupper($instructor) ?><br>
    <div style="display: inline-flex; align-items: top;">Signature: <?= $signatureImgTag ?></div><br>
    Date: <?= $contract_date ?></p>
  </div>

  <hr>

  <h3>BANK ACCOUNT DETAILS</h3>
  <p style="color: red;">The following bank account details were provided by the Instructor for payment processing:</p>
  <div style="background:#f5f5f5; border:1px solid #ccc; padding:15px; white-space:pre-wrap; font-family: Arial, Serif;">
    <?= $bankDetails ?>
  </div>

</body>
</html>

<?php
// Save the generated HTML to a file
$htmlContent = ob_get_clean();
file_put_contents($contractFilePath, $htmlContent);

// Optionally display the contract after saving
echo $htmlContent;
?>
