<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Welcome to iTV</title>


  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom CSS -->
  <link rel="stylesheet" href="style.css">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

</head>
<body>

  <!-- Header -->
<?php include 'header.php'; ?>


  <!-- Home Section -->
  <main id="homeTab">
    <!-- Hero / Banner -->
    <div class="hero">
      <div class='custom-bg'>
        <div class="">
          <div class="row">
            <div class="col">
              <div class='d-flex flex-column align-items-start'>
                <div>
                  <i>
                    <span id='logoi'>i</span>
                    <span id='logot'>t</span>
                    <span id='logov'>v</span>
                  </i>
                </div>
                <div class='text-center '>
                  <p class='cusotm-p'>
                    long-term cooperation with famous film <br />
                    and television companies <br />
                    looking forward to someone joining
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
<br>
        <!-- Carousel section  -->
        <div class="conteudo--geral">
          <div class="">
            <div class="container-carrossel">
              <div class="carrosel">
                <div class="carrosel-item"><img src="./Assests/nature1.jpg" alt="slide1" /></div>
                <div class="carrosel-item"><img src="./Assests/nature3.jpg" alt="slide3" /></div>
                <div class="carrosel-item"><img src="./Assests/nature1.jpg" alt="slide4" /></div>
                <div class="carrosel-item"><img src="./Assests/nature2.jpg" alt="slide2" /></div>
                <div class="carrosel-item"><img src="./Assests/nature2.jpg" alt="slide5" /></div>
                <div class="carrosel-item"><img src="./Assests/nature3.jpg" alt="slide6" /></div>
                <div class="carrosel-item"><img src="./Assests/nature1.jpg" alt="slide7" /></div>
              </div>
            </div>
          </div>
        </div>
        <br />
      </div>
    </div>
    <!-- End Hero -->

    <!-- Menu Grid -->
   <div class="menu-grid ">
  <div class="menu-item">
    <a href="./companyprofile.php" class="d-block p-2 text-decoration-none text-black">
      <i class="fas fa-building me-2"></i> Company Profile
    </a>
  </div>
  <div class="menu-item">
    <a href="./latestEvents.php" class="d-block p-2 text-decoration-none text-black">
      <i class="fas fa-calendar-alt me-2"></i> Latest Events
    </a>
  </div>
  <div class="menu-item">
    <a href="./inviteFriendshome.php" class="d-block p-2 text-decoration-none text-black">
      <i class="fas fa-user-plus me-2"></i> Invite Friends
    </a>
  </div>
  <div class="menu-item">
    <a href="./hiringManager.php" class="d-block p-2 text-decoration-none text-black">
      <i class="fas fa-user-tie me-2"></i> Hiring Manager
    </a>
  </div>
  <div class="menu-item">
    <a href="./myWallet.php" class="d-block p-2 text-decoration-none text-black">
      <i class="fas fa-wallet me-2"></i> My Wallet
    </a>
  </div>
  <div class="menu-item">
    <a href="./vipArea.php" class="d-block p-2 text-decoration-none text-black">
      <i class="fas fa-star me-2"></i> VIP Area
    </a>
  </div>
</div>


    <div class="invite-banner">
      <img src="https://cdn-icons-png.flaticon.com/512/597/597177.png" alt="Invite Icon" />
      <p>Invite friends to join<br>Get more income</p>
    </div>
    <br><br><br>
  </main>

  <!-- Task Section -->
  <main id="taskTab" style="display:none;padding:1rem;">
   <div class="text-center mt-5">
     <h2 class="text-warning ">My Tasks</h2>
    <p>Tasks will appear here...</p>
   </div>
  </main>

  <!-- VIP Section -->
  <main id="vipTab" style="display:none; padding:1rem;">
    <h2 class="text-warning  mb-3">VIP Membership</h2>

    <!-- Identity Card -->
    <div class="card vip-card text-white identity px-md-5">
      <div class="card-body d-flex gap-5">
        <div>
          <div>
            <h5 class="card-title">Intern</h5>
            <p>Your identity</p>
          </div>
          <div>
            <p><strong>Daily Tasks:</strong> 5</p>
            <p><strong>Job bond:</strong> PKR 0</p>
          </div>
        </div>
        <div class="ms-auto text-end ">
          <p><strong>Effective date</strong></p>
          <p>2025-08-11 — 2025-08-14</p>
        </div>
      </div>
    </div>

    <!-- Intern Package -->
    <div class="card vip-card dark-card text-light px-md-5">
      <div class="card-body d-flex justify-content-between align-items-center">
        <div>
          <h6 class="mb-1">Intern</h6>
          <p class="mb-0">PKR 26.00 / Per order<br>Daily Tasks: 5<br>PKR 0</p>
        </div>
        <span class="badge bg-warning rounded-circle p-3"><i class="fas fa-fire"></i></span>
      </div>
    </div>

    <!-- P1 to P10 Packages -->
    <div class="card vip-card p1">
      <div class="card-body d-flex justify-content-between align-items-center px-md-5">
        <div>
          <h6 class="mb-1">P1</h6>
          <p class="mb-0">PKR 26.00 / Per order<br>Daily Tasks: 5<br>PKR 3900</p>
        </div>
        <div class="d-flex flex-column align-items-center">
          <span class="badge bg-warning rounded-circle p-3 mb-3"><i class="fas fa-fire"></i></span>
          <button class="btn btn-light btn-sm border-0 shadow-0" style="background: inherit;">Join now</button>
        </div>
      </div>
    </div>

    <div class="card vip-card p2">
      <div class="card-body d-flex justify-content-between align-items-center px-md-5">
        <div>
          <h6 class="mb-1">P2</h6>
          <p class="mb-0">PKR 62.00 / Per order<br>Daily Tasks: 10<br>PKR 18000</p>
        </div>
        <div class="d-flex flex-column align-items-center">
          <span class="badge bg-warning rounded-circle p-3 mb-3"><i class="fas fa-fire"></i></span>
          <button class="btn btn-light btn-sm border-0 shadow-0" style="background: inherit;">Join now</button>
        </div>
      </div>
    </div>

    <div class="card vip-card p3">
      <div class="card-body d-flex justify-content-between align-items-center px-md-5">
        <div>
          <h6 class="mb-1">P3</h6>
          <p class="mb-0">PKR 39.00 / Per order<br>Daily Tasks: 20<br>PKR 52000</p>
        </div>
        <div class="d-flex flex-column align-items-center">
          <span class="badge bg-warning rounded-circle p-3 mb-3"><i class="fas fa-fire"></i></span>
          <button class="btn btn-light btn-sm border-0 shadow-0" style="background: inherit;">Join now</button>
        </div>
      </div>
    </div>

    <div class="card vip-card p4">
      <div class="card-body d-flex justify-content-between align-items-center px-md-5">
        <div>
          <h6 class="mb-1">P4</h6>
          <p class="mb-0">PKR 145.00 / Per order<br>Daily Tasks: 30<br>PKR 120000</p>
        </div>
        <div class="d-flex flex-column align-items-center">
          <span class="badge bg-warning rounded-circle p-3 mb-3"><i class="fas fa-fire"></i></span>
          <button class="btn btn-light btn-sm border-0 shadow-0" style="background: inherit;">Join now</button>
        </div>
      </div>
    </div>

    <div class="card vip-card p5">
      <div class="card-body d-flex justify-content-between align-items-center px-md-5">
        <div>
          <h6 class="mb-1">P5</h6>
          <p class="mb-0">PKR 500.00 / Per order<br>Daily Tasks: 25<br>PKR 250000</p>
        </div>
        <div class="d-flex flex-column align-items-center">
          <span class="badge bg-warning rounded-circle p-3 mb-3"><i class="fas fa-fire"></i></span>
          <button class="btn btn-light btn-sm border-0 shadow-0" style="background: inherit;">Join now</button>
        </div>
      </div>
    </div>

    <div class="card vip-card p6">
      <div class="card-body d-flex justify-content-between align-items-center px-md-5">
        <div>
          <h6 class="mb-1">P6</h6>
          <p class="mb-0">PKR 350.00 / Per order<br>Daily Tasks: 60<br>PKR 550000</p>
        </div>
        <div class="d-flex flex-column align-items-center">
          <span class="badge bg-warning rounded-circle p-3 mb-3"><i class="fas fa-fire"></i></span>
          <button class="btn btn-light btn-sm border-0 shadow-0" style="background: inherit;">Join now</button>
        </div>
      </div>
    </div>

    <div class="card vip-card p7">
      <div class="card-body d-flex justify-content-between align-items-center px-md-5">
        <div>
          <h6 class="mb-1">P7</h6>
          <p class="mb-0">PKR 720.00 / Per order<br>Daily Tasks: 85<br>PKR 1100000</p>
        </div>
        <div class="d-flex flex-column align-items-center">
          <span class="badge bg-warning rounded-circle p-3 mb-3"><i class="fas fa-fire"></i></span>
          <button class="btn btn-light btn-sm border-0 shadow-0" style="background: inherit;">Join now</button>
        </div>
      </div>
    </div>

    <div class="card vip-card p8">
      <div class="card-body d-flex justify-content-between align-items-center px-md-5">
        <div>
          <h6 class="mb-1">P8</h6>
          <p class="mb-0">PKR 1300.00 / Per order<br>Daily Tasks: 100<br>PKR 2200000</p>
        </div>
        <div class="d-flex flex-column align-items-center">
          <span class="badge bg-warning rounded-circle p-3 mb-3"><i class="fas fa-fire"></i></span>
          <button class="btn btn-light btn-sm border-0 shadow-0" style="background: inherit;">Join now</button>
        </div>
      </div>
    </div>

    <div class="card vip-card p9">
      <div class="card-body d-flex justify-content-between align-items-center px-md-5">
        <div>
          <h6 class="mb-1">P9</h6>
          <p class="mb-0">PKR 2000.00 / Per order<br>Daily Tasks: 120<br>PKR 4000000</p>
        </div>
        <div class="d-flex flex-column align-items-center">
          <span class="badge bg-warning rounded-circle p-3 mb-3"><i class="fas fa-fire"></i></span>
          <button class="btn btn-light btn-sm border-0 shadow-0" style="background: inherit;">Join now</button>
        </div>
      </div>
    </div>

    <div class="card vip-card p10">
      <div class="card-body d-flex justify-content-between align-items-center px-md-5">
        <div>
          <h6 class="mb-1">P10</h6>
          <p class="mb-0">PKR 2800.00 / Per order<br>Daily Tasks: 150<br>PKR 7000000</p>
        </div>
        <div class="d-flex flex-column align-items-center">
          <span class="badge bg-warning rounded-circle p-3 mb-3"><i class="fas fa-fire"></i></span>
          <button class="btn btn-light btn-sm border-0 shadow-0" style="background: inherit;">Join now</button>
        </div>
      </div>
    </div>
    <br><br><br><br>

  </main>

  <!-- Profit Section -->
  <main id="profitTab" class=" my-4 custom-profit-card" style="display:none;">
    <div class="">
      <h2 class="text-center text-warning mb-3">Position Level and Income</h2>
    <p class="currency-pill ms-5  ms-sm-2">Currency Unit (PKR)</p>

  <div class="profit-card p-3  p-sm-1 rounded-3 mt-3 custom-profit-card">
  <div class="table-wrap overflow-auto p-sm-1 rounded-3">
    <table class="table table-border profit-table">
      <thead>
        <tr>
          <th>Position Level</th>
          <th>Job Security</th>
          <th>Number of Tasks</th>
          <th>Unit Price</th>
          <th>Daily Income</th>
          <th>Monthly Income</th>
          <th>Annual Income</th>
        </tr>
      </thead>
      <tbody>
        <tr><td>Intern</td><td>0</td><td>5</td><td>26</td><td>130</td><td>___</td><td>___</td></tr>
        <tr><td>P1</td><td>3900</td><td>5</td><td>26</td><td>130</td><td>3900</td><td>47450</td></tr>
        <tr><td>P2</td><td>18000</td><td>10</td><td>62</td><td>620</td><td>18600</td><td>226300</td></tr>
        <tr><td>P3</td><td>52000</td><td>20</td><td>93</td><td>1860</td><td>55800</td><td>678900</td></tr>
        <tr><td>P4</td><td>120000</td><td>30</td><td>145</td><td>4350</td><td>130500</td><td>1587750</td></tr>
        <tr><td>P5</td><td>250000</td><td>50</td><td>210</td><td>10500</td><td>315000</td><td>3832500</td></tr>
        <tr><td>P6</td><td>550000</td><td>60</td><td>350</td><td>21000</td><td>630000</td><td>7665000</td></tr>
        <tr><td>P7</td><td>1100000</td><td>80</td><td>720</td><td>57600</td><td>1728000</td><td>21024000</td></tr>
        <tr><td>P8</td><td>2200000</td><td>100</td><td>1300</td><td>130000</td><td>3900000</td><td>47450000</td></tr>
        <tr><td>P9</td><td>4200000</td><td>120</td><td>2000</td><td>240000</td><td>7200000</td><td>87600000</td></tr>
        <tr><td>P10</td><td>7000000</td><td>150</td><td>2800</td><td>420000</td><td>12600000</td><td>153300000</td></tr>
      </tbody>
    </table>
  </div>
</div>

    <div class="p-3 text-light custom-profit-card">
       <div class="vip-info-card mb-3">
    <h5 class="fw-bold text-warning">Intern</h5>
    <p>
      Interns do not need a work deposit, and can receive tasks per day.  
      The income for each task is <strong>26 PKR</strong>, and <strong>130 PKR</strong> can be obtained per day.  
      The internship period is <strong>4 days</strong>.
    </p>
  </div>

  <!-- P1 -->
  <div class="vip-info-card mb-3">
    <h5 class="fw-bold text-danger">P1</h5>
    <p>
      The job deposit for P1 is <strong>3,900 PKR</strong>.  
      There are 5 tasks every day, and the income of each task is <strong>26 PKR</strong>,  
      so the daily income is <strong>130 PKR</strong>,  
      the monthly income is <strong>3,900 PKR</strong>,  
      and the annual income is <strong>47,450 PKR</strong>.  
      The validity period of this job is <strong>1 year</strong>.
    </p>
  </div>

  <!-- P2 -->
  <div class="vip-info-card mb-3">
    <h5 class="fw-bold text-danger">P2</h5>
    <p>
      The job deposit for P2 is <strong>16,000 PKR</strong>.  
      There are 10 tasks every day, and the income of each task is <strong>62 PKR</strong>,  
      so the daily income is <strong>620 PKR</strong>,  
      the monthly income is <strong>18,600 PKR</strong>,  
      and the annual income is <strong>226,300 PKR</strong>.  
      The validity period of this job is <strong>1 year</strong>.
    </p>
  </div>

  <!-- P3 -->
  <div class="vip-info-card mb-3">
    <h5 class="fw-bold text-danger">P3</h5>
    <p>
      The job deposit for P3 is <strong>52,000 PKR</strong>.  
      There are 20 tasks every day, and the income of each task is <strong>93 PKR</strong>,  
      so the daily income is <strong>1860 PKR</strong>,  
      the monthly income is <strong>55,800 PKR</strong>,  
      and the annual income is <strong>678,900 PKR</strong>.  
      The validity period of this job is <strong>1 year</strong>.
    </p>
  </div>

  <!-- P4 -->
  <div class="vip-info-card mb-3">
    <h5 class="fw-bold text-danger">P4</h5>
    <p>
      The job deposit for P4 is <strong>120,000 PKR</strong>.  
      There are 30 tasks every day, and the income of each task is <strong>145 PKR</strong>,  
      so the daily income is <strong>4350 PKR</strong>,  
      the monthly income is <strong>130,500 PKR</strong>,  
      and the annual income is <strong>1,587,750 PKR</strong>.  
      The validity period of this job is <strong>1 year</strong>.
    </p>
  </div>
    <!-- P5 -->
  <div class="vip-info-card mb-3">
    <h5 class="fw-bold text-danger">P5</h5>
    <p>
      The job deposit for P4 is <strong>120,000 PKR</strong>.  
      There are 30 tasks every day, and the income of each task is <strong>145 PKR</strong>,  
      so the daily income is <strong>4350 PKR</strong>,  
      the monthly income is <strong>130,500 PKR</strong>,  
      and the annual income is <strong>1,587,750 PKR</strong>.  
      The validity period of this job is <strong>1 year</strong>.
    </p>
  </div>
    <!-- P6 -->
  <div class="vip-info-card mb-3">
    <h5 class="fw-bold text-danger">P6</h5>
    <p>
      The job deposit for P4 is <strong>120,000 PKR</strong>.  
      There are 30 tasks every day, and the income of each task is <strong>145 PKR</strong>,  
      so the daily income is <strong>4350 PKR</strong>,  
      the monthly income is <strong>130,500 PKR</strong>,  
      and the annual income is <strong>1,587,750 PKR</strong>.  
      The validity period of this job is <strong>1 year</strong>.
    </p>
  </div>
    <!-- P7 -->
  <div class="vip-info-card mb-3">
    <h5 class="fw-bold text-danger">P7</h5>
    <p>
      The job deposit for P4 is <strong>120,000 PKR</strong>.  
      There are 30 tasks every day, and the income of each task is <strong>145 PKR</strong>,  
      so the daily income is <strong>4350 PKR</strong>,  
      the monthly income is <strong>130,500 PKR</strong>,  
      and the annual income is <strong>1,587,750 PKR</strong>.  
      The validity period of this job is <strong>1 year</strong>.
    </p>
  </div>
    <!-- P8 -->
  <div class="vip-info-card mb-3">
    <h5 class="fw-bold text-danger">P8</h5>
    <p>
      The job deposit for P4 is <strong>120,000 PKR</strong>.  
      There are 30 tasks every day, and the income of each task is <strong>145 PKR</strong>,  
      so the daily income is <strong>4350 PKR</strong>,  
      the monthly income is <strong>130,500 PKR</strong>,  
      and the annual income is <strong>1,587,750 PKR</strong>.  
      The validity period of this job is <strong>1 year</strong>.
    </p>
  </div>
    <!-- P9 -->
  <div class="vip-info-card mb-3">
    <h5 class="fw-bold text-danger">P9</h5>
    <p>
      The job deposit for P4 is <strong>120,000 PKR</strong>.  
      There are 30 tasks every day, and the income of each task is <strong>145 PKR</strong>,  
      so the daily income is <strong>4350 PKR</strong>,  
      the monthly income is <strong>130,500 PKR</strong>,  
      and the annual income is <strong>1,587,750 PKR</strong>.  
      The validity period of this job is <strong>1 year</strong>.
    </p>
  </div>
    <!-- P10 -->
  <div class="vip-info-card mb-3">
    <h5 class="fw-bold text-danger">P10</h5>
    <p>
      The job deposit for P4 is <strong>120,000 PKR</strong>.  
      There are 30 tasks every day, and the income of each task is <strong>145 PKR</strong>,  
      so the daily income is <strong>4350 PKR</strong>,  
      the monthly income is <strong>130,500 PKR</strong>,  
      and the annual income is <strong>1,587,750 PKR</strong>.  
      The validity period of this job is <strong>1 year</strong>.
    </p>
  </div>
    </div>
    </div>
  <div class="mx-5 mx-sm-1 mx-sm-custom">
  <div class="">
    <div class="row">
      <div class="col">

        <!-- Section 1 -->
        <p class="mx-5 mx-sm-1 px-2 px-sm-0">
          <b class="text-danger">The Following are the instructions for referral rewards:</b>
        </p>
        <div class="px-2 px-sm-0">
          <p class="mx-5 mx-sm-1">
            <b>
              For example, if you are at P1 and recommend subordinate A to become P1, 
              you can get an invitation reward of 312PKR. If your A-level employee 
              recommends subordinate B to become P1, you can get 117PKR. If your 
              B-level employee recommends subordinate C to become P1, you can get 39PKR.
            </b>
          </p>
        </div>

        <!-- Section 2 -->
        <p class="mx-5 mx-sm-1 px-2 px-sm-0">
          <b class="text-danger">Give examples (key points)</b>
        </p>
        <div class=" px-2 px-sm-0">
          <p class="mx-5 mx-sm-1">
            <b>If you are at P1 level and recommend subordinate A becomes P2, 
              you will receive only 8% of the P1 (312PKR) invitation reward.</b>
          </p>
          <p class="mx-5 mx-sm-1">
            <b>If you are a P4 member and recommend subordinate A to become P4, 
              you will receive 8% of the P4 invitation reward (9600PKR).</b>
          </p>
          <p class="mx-5 mx-sm-1">
            <b>Therefore, if you invite a subordinate with a higher level than you, 
              you can only get 8% of the invitation reward of the current level.</b>
          </p>
          <p class="mx-5 mx-sm-1">
            <b>As you gain higher membership levels, you can earn higher invitation rewards. 
              This will greatly increase your income.</b>
          </p>
        </div>

      </div>
    </div>
  </div>
</div>

    <br><br><br><br>
  </main>

  <!-- My Account Section -->
  <!-- My Account Section -->
<main id="myTab" style="display:none; padding:1rem;">

  <!-- Profile Header -->
  <div class="card text-white border-0 mb-3" style="background: linear-gradient(to bottom, #2c2c2c, #000000); border-radius:15px;">
    <div class="card-body d-flex align-items-center justify-content-between">
      <div class="d-flex align-items-center gap-3">
        <img src="https://via.placeholder.com/60" class="rounded-circle border border-light" alt="User" width="60" height="60">
        <div>
          <h6 class="mb-0">0309337...</h6>
          <small class="text-light">My wallet</small>
        </div>
      </div>
      <i class="fa-solid fa-wallet fs-4 text-light"></i>
    </div>
  </div>

  <!-- Wallets -->
  <div class="text-center mb-3">
    <p class="mb-1">Main Wallet (PKR)</p>
    <h3 class="text-warning fw-bold">0</h3>
    <p class="mb-1">Commission Wallet (PKR)</p>
    <h5 class="text-warning fw-bold">0</h5>
  </div>

  <!-- Earnings Grid -->
  <div class="row text-center g-2 mb-3">
    <div class="col-6">
      <div class="p-3 bg-dark text-light rounded-3">
        Yesterday's earnings <br><span class="text-warning">0.00</span>
      </div>
    </div>
    <div class="col-6">
      <div class="p-3 bg-dark text-light rounded-3">
        Today's earnings <br><span class="text-warning">0.00</span>
      </div>
    </div>
    <div class="col-6">
      <div class="p-3 bg-dark text-light rounded-3">
        This month's earnings <br><span class="text-warning">0.00</span>
      </div>
    </div>
    <div class="col-6">
      <div class="p-3 bg-dark text-light rounded-3">
        This week's earnings <br><span class="text-warning">0.00</span>
      </div>
    </div>
    <div class="col-4">
      <div class="p-3 bg-dark text-light rounded-3">
        Total revenue <br><span class="text-warning">0.00</span>
      </div>
    </div>
    <div class="col-4">
      <div class="p-3 bg-dark text-light rounded-3">
        Subordinate task <br>commission <br><span class="text-warning">0.00</span>
      </div>
    </div>
    <div class="col-4">
      <div class="p-3 bg-dark text-light rounded-3">
        Referral rebate <br><span class="text-warning">0.00</span>
      </div>
    </div>
  </div>

  <!-- Bottom Menu -->
  <div class="list-group ">
    <a href="./personalInfo.php" class="list-group-item list-group-item-dark d-flex justify-content-between align-items-center bg-dark text-light border-0 px-md-5">
      <span><i class="fa-solid fa-user text-primary me-2"></i> Personal information</span>
      <i class="fa-solid fa-chevron-right"></i>
    </a>
    <a href="./tastRecords.php" class="list-group-item list-group-item-dark d-flex justify-content-between align-items-center bg-dark text-light border-0 px-md-5">
      <span><i class="fa-solid fa-clipboard-list text-info me-2"></i> Task records</span>
      <i class="fa-solid fa-chevron-right"></i>
    </a>
    <a href="./dailyStatement.php" class="list-group-item list-group-item-dark d-flex justify-content-between align-items-center bg-dark text-light border-0 px-md-5">
      <span><i class="fa-solid fa-file-invoice text-primary me-2"></i> Daily statement</span>
      <i class="fa-solid fa-chevron-right"></i>
    </a>
     <a href="./teamReport.php" class="list-group-item list-group-item-dark d-flex justify-content-between align-items-center bg-dark text-light border-0 px-md-5">
      <span><i class="fa-solid fa-people-group text-primary me-2"></i> Team Report</span>
      <i class="fa-solid fa-chevron-right"></i>
    </a>
     <a href="./inviteFriend.php" class="list-group-item list-group-item-dark d-flex justify-content-between align-items-center bg-dark text-light border-0 px-md-5">
      <span><i class="fa-solid fa-envelope-open-text text-primary me-2"></i> Invite Friends</span>
      <i class="fa-solid fa-chevron-right"></i>
    </a>
     <a href="./FinancialRecord.php" class="list-group-item list-group-item-dark d-flex justify-content-between align-items-center bg-dark text-light border-0 px-md-5">
      <span><i class="fa-solid fa-book text-primary me-2"></i> Financial Records</span>
      <i class="fa-solid fa-chevron-right"></i>
    </a>
     <a href="./loan.php" class="list-group-item list-group-item-dark d-flex justify-content-between align-items-center bg-dark text-light border-0 px-md-5">
      <span><i class="fa-solid fa-coins text-primary me-2"></i> Interest-free-loan</span>
      <i class="fa-solid fa-chevron-right"></i>
    </a>
     <a href="./funds.php" class="list-group-item list-group-item-dark d-flex justify-content-between align-items-center bg-dark text-light border-0 px-md-5">
      <span><i class="fa-solid fa-chart-simple text-primary me-2"></i> Wealth Fund</span>
      <i class="fa-solid fa-chevron-right"></i>
    </a>
     <a href="./lukcyDraw.php" class="list-group-item list-group-item-dark d-flex justify-content-between align-items-center bg-dark text-light border-0 px-md-5">
      <span><i class="fa-solid fa-arrows-spin text-primary me-2"></i> Lucky Draw</span>
      <i class="fa-solid fa-chevron-right"></i>
    </a>
     <a href="./points.php" class="list-group-item list-group-item-dark d-flex justify-content-between align-items-center bg-dark text-light border-0 px-md-5">
      <span><i class="fa-solid fa-coins text-primary me-2"></i> Point System</span>
      <i class="fa-solid fa-chevron-right"></i>
    </a>
     <a href="./mystery.php" class="list-group-item list-group-item-dark d-flex justify-content-between align-items-center bg-dark text-light border-0  px-md-5">
      <span><i class="fa-solid fa-gift text-primary me-2"></i> Mystery Box</span>
      <i class="fa-solid fa-chevron-right"></i>
    </a>
     <a href="./download.php" class="list-group-item list-group-item-dark d-flex justify-content-between align-items-center bg-dark text-light border-0 px-md-5">
      <span><i class="fa-solid fa-file-invoice text-primary me-2"></i> Download APP</span>
      <i class="fa-solid fa-chevron-right"></i>
    </a>
  </div>
<br><br><br><br><br><br>
</main>


  <!-- Footer -->
    <?php include 'footer.php'; ?>


  <!-- Bootstrap JS + Custom JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Custom js  -->
  <script src="script.js"></script>
   

</body> 
</html>
