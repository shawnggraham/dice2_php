<?php
$JETTY_URL = 'http://localhost:8080/dice2/roll';
$result = null;
$error  = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dice  = trim($_POST['dice']  ?? '');
    $sides = trim($_POST['sides'] ?? '');
    if ($dice === '' || $sides === '') {
        $error = 'Enter both numbers.';
    } else {
        $ch = curl_init($JETTY_URL);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query(['dice' => $dice, 'sides' => $sides]),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 2,
            CURLOPT_TIMEOUT => 5,
            CURLOPT_HTTPHEADER => ['Accept: application/json'],
        ]);
        $raw = curl_exec($ch);
        $curl_err = curl_error($ch);
        $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($curl_err) {
            $error = "HTTP error: $curl_err";
        } elseif ($http >= 400) {
            $error = "Servlet returned HTTP $http: " . ($raw ?? '');
        } else {
            $data = json_decode($raw, true);
            if (!is_array($data)) {
                $error = 'Invalid JSON from servlet.';
            } elseif (!empty($data['error'])) {
                $error = (string)$data['error'];
            } else {
                $result = $data;
            }
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dice Roller</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body{font-family:system-ui,Segoe UI,Roboto,Ubuntu,Arial,sans-serif;margin:24px}
    form{display:grid;gap:10px;max-width:420px}
    .row{display:flex;gap:12px}
    label{display:grid;gap:6px;flex:1}
    input{padding:10px;border:1px solid #ccc;border-radius:6px;font-size:16px}
    button{padding:10px 14px;border:0;border-radius:6px;background:#222;color:#fff;cursor:pointer;font-size:16px}
    .card{margin-top:18px;padding:16px;border:1px solid #e3e3e3;border-radius:8px;background:#fafafa}
    .err{color:#b00020}
    ul{margin:8px 0 0 18px}
    code{background:#f2f2f2;padding:2px 4px;border-radius:4px}
    #dice-gif{display:none;margin-top:20px}

    .button-link {
      display:inline-block;
      margin-bottom:20px;
      padding:10px 16px;
      background:#007bff;
      color:#fff !important;
      font-weight:bold;
      text-decoration:none;
      border-radius:6px;
      transition:background .2s ease-in-out;
    }
    .button-link:hover {
      background:#0056b3;
    }
  </style>
  <script>
    function showDiceAnimation(){
      document.getElementById('dice-gif').style.display='block';
      // hide again after 2 seconds
      setTimeout(function(){
        document.getElementById('dice-gif').style.display='none';
        document.getElementById('roller-form').submit();
      },2000);
      return false; // prevent immediate submit
    }
  </script>
</head>
<body>
  <!-- Top Button to Project Debrief -->
  <a class="button-link" href="project_debrief.php">📄 Project Debrief</a>

  <h1>Dice Roller</h1>

  <form id="roller-form" method="post" onsubmit="return showDiceAnimation();">
    <div class="row">
      <label>Number of dice
        <input type="number" name="dice" min="1" step="1" required
               value="<?php echo htmlspecialchars($_POST['dice'] ?? '') ?>">
      </label>
      <label>Number of sides
        <input type="number" name="sides" min="2" step="1" required
               value="<?php echo htmlspecialchars($_POST['sides'] ?? '') ?>">
      </label>
    </div>
    <button type="submit">Roll</button>
  </form>

  <img id="dice-gif" src="stan-dice.gif" alt="Rolling dice...">

  <?php if ($error): ?>
    <div class="card err"><strong>Error:</strong> <?php echo htmlspecialchars($error); ?></div>
  <?php elseif ($result): ?>
    <div class="card">
      <h2>Results (<?php echo htmlspecialchars($result['notation'] ?? ''); ?>)</h2>
      <ul>
        <li>Total: <strong><?php echo (int)$result['total']; ?></strong></li>
        <li>Min: <?php echo (int)$result['min']; ?></li>
        <li>Max: <?php echo (int)$result['max']; ?></li>
        <li>Average: <?php echo htmlspecialchars((string)$result['average']); ?></li>
        <li>Median: <?php echo htmlspecialchars((string)$result['median']); ?></li>
        <li>Count: <?php echo is_array($result['results']) ? count($result['results']) : 0; ?></li>
      </ul>
      <p><strong>All rolls:</strong> <?php echo htmlspecialchars(implode(', ', $result['results'] ?? [])); ?></p>
    </div>
  <?php endif; ?>
</body>
</html>
