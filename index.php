<?php
$students = [
    ['name' => 'Jay', 'section' => 'II-A', 'gender' => 'Male', 'Math' => 1.2, 'Science' => 2.0, 'Filipino' => 1.5, 'English' => 3.1],
    ['name' => 'Mark', 'section' => 'II-B', 'gender' => 'Male', 'Math' => 2.0, 'Science' => 3.5, 'Filipino' => 2.1, 'English' => 1.2],
    ['name' => 'Kris', 'section' => 'II-A', 'gender' => 'Female', 'Math' => 1.5, 'Science' => 1.5, 'Filipino' => 1.2, 'English' => 3.2],
    ['name' => 'Mae', 'section' => 'II-A', 'gender' => 'Female', 'Math' => 3.5, 'Science' => 1.9, 'Filipino' => 3.3, 'English' => 1.0],
    ['name' => 'Danny', 'section' => 'II-A', 'gender' => 'Male', 'Math' => 3.1, 'Science' => 1.0, 'Filipino' => 1.3, 'English' => 1.9],
    ['name' => 'Karl', 'section' => 'II-B', 'gender' => 'Male', 'Math' => 1.5, 'Science' => 1.8, 'Filipino' => 2.3, 'English' => 2.1],
    ['name' => 'Yow', 'section' => 'II-B', 'gender' => 'Male', 'Math' => 2.3, 'Science' => 4.3, 'Filipino' => 1.1, 'English' => 1.8],
    ['name' => 'Sarah', 'section' => 'II-A', 'gender' => 'Female', 'Math' => 1.3, 'Science' => 3.1, 'Filipino' => 1.8, 'English' => 3.5],
    ['name' => 'Kaye', 'section' => 'II-A', 'gender' => 'Female', 'Math' => 1.1, 'Science' => 2.9, 'Filipino' => 1.4, 'English' => 3.0],
    ['name' => 'Jake', 'section' => 'II-B', 'gender' => 'Male', 'Math' => 2.6, 'Science' => 1.3, 'Filipino' => 2.2, 'English' => 1.4],
    ['name' => 'Mike', 'section' => 'II-B', 'gender' => 'Male', 'Math' => 2.2, 'Science' => 3.2, 'Filipino' => 1.7, 'English' => 2.5],
    ['name' => 'Kimmy', 'section' => 'II-B', 'gender' => 'Female', 'Math' => 1.7, 'Science' => 3.0, 'Filipino' => 1.4, 'English' => 1.3],
    ['name' => 'Jenny', 'section' => 'II-B', 'gender' => 'Female', 'Math' => 3.6, 'Science' => 2.2, 'Filipino' => 3.1, 'English' => 2.7],
    ['name' => 'Alaiza', 'section' => 'II-A', 'gender' => 'Female', 'Math' => 4.2, 'Science' => 2.4, 'Filipino' => 2.8, 'English' => 1.1],
    ['name' => 'Nikki', 'section' => 'II-B', 'gender' => 'Female', 'Math' => 1.6, 'Science' => 1.7, 'Filipino' => 2.3, 'English' => 2.4],
    ['name' => 'Ben', 'section' => 'II-A', 'gender' => 'Male', 'Math' => 1.9, 'Science' => 1.3, 'Filipino' => 3.2, 'English' => 2.9]
];

// Handle Question
$answer = "";
if (isset($_POST['question'])) {
    $q = strtolower(trim($_POST['question']));
    
    // --- Q1: How many students in section A or B ---
    if (preg_match('/how many students in section (a|b)/', $q, $m)) {
        $sec = strtoupper("II-" . $m[1]);
        $count = count(array_filter($students, fn($s) => $s['section'] == $sec));
        $answer = $count > 0 ? "There are $count students in $sec." : "There are no students in $sec.";
    }

    // --- Q2: Who are the students in section A or B ---
    elseif (preg_match('/who are the students in section (a|b)/', $q, $m)) {
        $sec = strtoupper("II-" . $m[1]);
        $list = array_map(fn($s) => $s['name'], array_filter($students, fn($s) => $s['section'] == $sec));
        $answer = count($list) ? "Students in $sec: " . implode(", ", $list) : "There are no students in $sec.";
    }

    // --- Q3: How many females in section ---
    elseif (preg_match('/how many females in section (a|b)/', $q, $m)) {
        $sec = strtoupper("II-" . $m[1]);
        $count = count(array_filter($students, fn($s) => $s['section'] == $sec && $s['gender'] == "Female"));
        if ($count == 0) $answer = "There are no girls in $sec.";
        elseif ($count == 1) $answer = "There is 1 girl in $sec.";
        else $answer = "There are $count girls in $sec.";
    }

    // --- Q4: How many males in section ---
    elseif (preg_match('/how many males in section (a|b)/', $q, $m)) {
        $sec = strtoupper("II-" . $m[1]);
        $count = count(array_filter($students, fn($s) => $s['section'] == $sec && $s['gender'] == "Male"));
        if ($count == 0) $answer = "There are no boys in $sec.";
        elseif ($count == 1) $answer = "There is 1 boy in $sec.";
        else $answer = "There are $count boys in $sec.";
    }

    // --- Q5: Average of student in subject ---
    elseif (preg_match('/average of (\w+) in (math|science|filipino|english)/', $q, $m)) {
        $name = ucfirst($m[1]); $sub = ucfirst($m[2]);
        $student = array_values(array_filter($students, fn($s) => strtolower($s['name']) == strtolower($name)));
        if (!$student) {
            $answer = "There is no student with the name \"$name\".";
        } elseif (!isset($student[0][$sub])) {
            $answer = "There is no subject \"$sub\".";
        } else {
            $answer = "$name's average in $sub is " . $student[0][$sub] . ".";
        }
    }

    // --- Q6: Who got the highest average in subject ---
    elseif (preg_match('/who got the highest average in (math|science|filipino|english)/', $q, $m)) {
        $sub = ucfirst($m[1]);
        $best = min($students, fn($a, $b) => $a[$sub] <=> $b[$sub]); // lowest grade = highest
        $answer = $best['name'] . " got the highest average in $sub with " . $best[$sub] . ".";
    }

    // --- Q7: Who got the lowest average in subject ---
    elseif (preg_match('/who got the lowest average in (math|science|filipino|english)/', $q, $m)) {
        $sub = ucfirst($m[1]);
        $worst = max($students, fn($a, $b) => $a[$sub] <=> $b[$sub]);
        $answer = $worst['name'] . " got the lowest average in $sub with " . $worst[$sub] . ".";
    }

    else {
        $answer = "I'm sorry, I can't understand your question.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Q&A System</title>
    <style>
        table { border-collapse: collapse; width: 100%; margin-bottom: 15px; }
        th, td { border: 1px solid black; padding: 8px; text-align: center; }
        th { background: #f2f2f2; }
        input[type=text] { width: 400px; padding: 5px; }
    </style>
</head>
<body>

<h2>Student List</h2>
<table>
    <tr>
        <th>Name</th><th>Section</th><th>Gender</th>
        <th>Math</th><th>Science</th><th>Filipino</th><th>English</th>
    </tr>
    <?php foreach($students as $s): ?>
    <tr>
        <td><?= $s['name'] ?></td>
        <td><?= $s['section'] ?></td>
        <td><?= $s['gender'] ?></td>
        <td><?= $s['Math'] ?></td>
        <td><?= $s['Science'] ?></td>
        <td><?= $s['Filipino'] ?></td>
        <td><?= $s['English'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<form method="POST">
    <input type="text" name="question" list="suggestions" placeholder="Type your question here...">
    <button type="submit">Ask</button>
</form>

<datalist id="suggestions">
    <option>How many students in section A</option>
    <option>How many students in section B</option>
    <option>Who are the students in section A</option>
    <option>Who are the students in section B</option>
    <option>How many females in section A</option>
    <option>How many females in section B</option>
    <option>How many males in section A</option>
    <option>How many males in section B</option>
    <option>Average of Jay in Math</option>
    <option>Average of Kris in Science</option>
    <option>Who got the highest average in Math</option>
    <option>Who got the lowest average in English</option>
</datalist>

<?php if ($answer): ?>
    <p><b>Answer:</b> <?= $answer ?></p>
<?php endif; ?>

</body>
</html>

