<?php
/*******************************************************
 * project_debrief.php — Project Debrief Page
 *******************************************************/
if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Project Debrief — Java Dice Roller</title>
  <link rel="stylesheet" href="style.css?v=1" />
  <style>
    body { font-family: Arial, sans-serif; line-height: 1.6; margin: 2rem; }
    h1, h2, h3 { margin-top: 1.5rem; }
    .toc { background: #f9f9f9; border: 1px solid #ddd; padding: 1rem; margin-bottom: 2rem; }
    .toc h2 { margin-top: 0; }
    .toc ul { list-style: none; padding-left: 0; }
    .toc li { margin: .3rem 0; }
    .toc a { text-decoration: none; color: #0077cc; }
    .toc a:hover { text-decoration: underline; }
    code { background: #eee; padding: 2px 4px; border-radius: 3px; }

    .button-link {
      display: inline-block;
      margin: .5rem .5rem .5rem 0;
      padding: .6rem 1.2rem;
      background: #007bff;
      color: #fff !important;
      font-weight: bold;
      text-decoration: none;
      border-radius: 6px;
      transition: background .2s ease-in-out;
    }
    .button-link:hover {
      background: #0056b3;
    }
    .proceed {
      margin-top: 2rem;
      padding: 1rem;
      background: #eef6ff;
      border: 1px solid #cce;
      text-align: center;
    }
  </style>
</head>
<body>
  <!-- Top Proceed Button -->
  <div class="proceed">
    <a class="button-link" href="index.php">🚀 Proceed to Dice Roller</a>
  </div>

  <h1>Project Debrief: Java Dice Roller</h1>
  <p><strong>Author:</strong> Shawn Graham<br>
     <strong>Date:</strong> September 2025<br>
     <strong>Course:</strong> Java</p>

  <div class="toc">
    <h2>Outline</h2>
    <ul>
      <li><a href="#intro">1. Introduction</a></li>
      <li><a href="#ui">2. User Interface First Approach</a></li>
      <li><a href="#java">3. Java Logic & Jetty Deployment</a></li>
      <li><a href="#integration">4. PHP ↔ Java Integration</a></li>
      <li><a href="#lessons">5. Lessons Learned</a></li>
      <li><a href="#repos">6. Source Repositories</a></li>
    </ul>
  </div>

  <h2 id="intro">1. Introduction</h2>
  <p>
    This proof-of-concept application demonstrates integrating a PHP/HTML front-end with a Java back-end
    running on Jetty. The project simulates dice rolls with flexible input (number of dice and sides),
    and returns results in JSON for display on a web page.
  </p>

  <h2 id="ui">2. User Interface First Approach</h2>
  <p>
    I find it easier to design applications by starting from the UI. By imagining what inputs and outputs the user
    expects, I can then figure out what has to happen behind the scenes. PHP and HTML are my preferred tools for
    gathering and displaying this information.
  </p>

  <h2 id="java">3. Java Logic & Jetty Deployment</h2>
  <p>
    All of the dice-rolling logic resides in Java. I leveraged IntelliJ and Maven to compile a <code>.war</code> file
    which runs on a Jetty application server. The Jetty server operates on the same VM as the Apache web server,
    allowing seamless interaction between front-end and back-end.
  </p>

  <h2 id="integration">4. PHP ↔ Java Integration</h2>
  <p>
    Input is collected from the PHP/HTML form and submitted via <code>curl</code> to the Jetty server.
    Jetty returns the results in JSON format, which PHP then parses and formats for display. The page refreshes
    after submission, so the user sees a clean presentation of the dice outcomes.
  </p>

  <h2 id="lessons">5. Lessons Learned</h2>
  <ul>
    <li>PHP excels at presentation, while Java is better at heavy computation.</li>
    <li>Python may be an even smoother partner for PHP/HTML, but this project was about Java practice.</li>
    <li>I learned how to navigate IntelliJ more effectively, especially using its diagnostics and debugging tools.</li>
    <li>I also learned how to configure the Jetty server and compile WAR files through IntelliJ and its Maven plugin.</li>
  </ul>

  <h2 id="repos">6. Source Repositories</h2>
  <p>The code is split into two public GitHub repositories:</p>
  <a class="button-link" href="https://github.com/shawnggraham/dice2" target="_blank">Java Repo</a>
  <a class="button-link" href="https://github.com/shawnggraham/dice2_php" target="_blank">PHP Repo</a>

  <!-- Bottom Proceed Button -->
  <div class="proceed">
    <a class="button-link" href="index.php">🚀 Proceed to Dice Roller</a>
  </div>

</body>
</html>
