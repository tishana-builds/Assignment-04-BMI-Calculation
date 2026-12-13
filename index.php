<?php
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function bmiCategory($bmi) {
    if ($bmi < 18.5) return 'Under Healthy Weight';
    if ($bmi < 25) return 'Healthy Weight';
    if ($bmi < 30) return 'Overweight';
    if ($bmi < 35) return 'Obese I';
    if ($bmi < 40) return 'Obese II';
    return 'Obese III';
}
$fullName = $_POST['full_name'] ?? '';
$age = $_POST['age'] ?? '';
$address = $_POST['address'] ?? '';
$contact = $_POST['contact'] ?? '';
$weight = $_POST['weight'] ?? '';
$height = $_POST['height'] ?? '';
$submitted = ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['calculate_bmi']));
$errors = [];
$bmi = $category = null;
$weightPounds = $heightFeet = $heightInches = null;
if ($submitted) {
    if (trim($fullName) === '') $errors[] = 'Please enter your full name.';
    if (!filter_var($age, FILTER_VALIDATE_INT) || (int)$age <= 0) $errors[] = 'Please enter a valid age.';
    if (trim($address) === '') $errors[] = 'Please enter your address.';
    if (trim($contact) === '') $errors[] = 'Please enter your contact number.';
    if (!is_numeric($weight) || (float)$weight <= 0) $errors[] = 'Please enter a valid weight in kilograms.';
    if (!is_numeric($height) || (float)$height <= 0) $errors[] = 'Please enter a valid height in centimetres.';
    if (!$errors) {
        $weightKg = (float)$weight;
        $heightCm = (float)$height;
        $bmi = $weightKg / (($heightCm / 100) ** 2);
        $category = bmiCategory($bmi);
        $weightPounds = $weightKg * 2.205;
        $totalInches = $heightCm / 2.54;
        $heightFeet = (int)floor($totalInches / 12);
        $heightInches = (int)round($totalInches - ($heightFeet * 12));
        if ($heightInches === 12) { $heightFeet++; $heightInches = 0; }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BMI Calculator and Report</title>
<style>
*{box-sizing:border-box}body{margin:0;padding:24px 12px;font-family:Arial,Helvetica,sans-serif;background:#f3f5f8;color:#222}.container{max-width:760px;margin:auto;padding:26px;background:#fff;border:1px solid #d4dbe3;border-radius:8px}h1,h2{text-align:center}h1{margin-top:0;font-size:25px}h2{font-size:21px}.form-grid{display:grid;grid-template-columns:160px 1fr;gap:13px;align-items:center}input{width:100%;padding:9px;border:1px solid #bfc7d1;border-radius:4px;font-size:14px}.measurements{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-top:22px}.measurements label{display:block;margin-bottom:8px}.buttons{display:flex;gap:12px;margin-top:20px}button{padding:10px 22px;border:0;border-radius:4px;cursor:pointer;font-size:15px}.submit{background:#1769aa;color:#fff}.clear{background:#e5e8ec;color:#222}.errors{background:#fff0f0;border:1px solid #e5aaaa;color:#8a1515;padding:12px 18px;border-radius:4px;margin-bottom:18px}.report{margin-top:28px;border:1px solid #bfc7d1;padding:20px}.report-info{line-height:1.8}table{width:100%;border-collapse:collapse;margin-top:18px}th,td{padding:12px 8px;text-align:center;border:1px solid #d4d9e0}th{background:#f0f3f7}.category{font-weight:bold}@media(max-width:600px){.container{padding:16px}.form-grid,.measurements{grid-template-columns:1fr}.form-grid{gap:6px}table{font-size:13px}th,td{padding:7px 4px}}@media print{body{background:white;padding:0}.container{border:0}.form-section,.buttons{display:none}.report{margin-top:0}}
</style>
</head>
<body><div class="container">
<div class="form-section">
<h1>BMI Calculator</h1>
<?php if ($errors): ?><div class="errors"><strong>Please correct the following:</strong><ul><?php foreach ($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" action="">
<div class="form-grid">
<label for="full_name">Full Name:</label><input id="full_name" name="full_name" type="text" value="<?= h($fullName) ?>" required>
<label for="age">Age:</label><input id="age" name="age" type="number" min="1" step="1" value="<?= h($age) ?>" required>
<label for="address">Address:</label><input id="address" name="address" type="text" value="<?= h($address) ?>" required>
<label for="contact">Contact Number:</label><input id="contact" name="contact" type="text" value="<?= h($contact) ?>" required>
</div>
<div class="measurements"><div><label for="weight">Weight (Kg)</label><input id="weight" name="weight" type="number" min="0.1" step="0.1" value="<?= h($weight) ?>" required></div><div><label for="height">Height (cm)</label><input id="height" name="height" type="number" min="1" step="0.1" value="<?= h($height) ?>" required></div></div>
<div class="buttons"><button class="submit" type="submit" name="calculate_bmi" value="1">Submit</button><button class="clear" type="button" onclick="clearFormFields()">Clear</button></div>
</form></div>
<?php if ($submitted && !$errors): ?>
<div class="report" id="bmi-report"><h2>BMI Report of <?= h($fullName) ?></h2><div class="report-info"><strong>Age:</strong> <?= h($age) ?><br><strong>Address:</strong> <?= h($address) ?><br><strong>Contact Number:</strong> <?= h($contact) ?></div>
<table><thead><tr><th>Weight (Pounds)</th><th>Height (Feet / Inches)</th><th>BMI</th></tr></thead><tbody><tr><td><?= number_format($weightPounds,1) ?></td><td><?= h($heightFeet) ?>' <?= h($heightInches) ?>&quot;</td><td><?= number_format($bmi,1) ?></td></tr><tr><td colspan="2"><strong>Category</strong></td><td class="category"><?= h($category) ?></td></tr></tbody></table>
<div class="buttons"><button class="submit" type="button" onclick="window.print()">Print Report</button></div></div>
<?php endif; ?>
</div>
<script>function clearFormFields(){document.querySelectorAll('form input').forEach(function(input){input.value='';});}</script>
</body></html>
