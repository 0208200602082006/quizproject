<?php
session_start();
include("../config/db.php");

/* =====================
   ADD QUESTION
===================== */
if (isset($_POST['add'])) {

    $course   = $_POST['course'];
    $semester = $_POST['semester'];
    $category = (int)$_POST['category'];
    $level    = $_POST['level'];

    $question = mysqli_real_escape_string($con, $_POST['question']);
    $o1 = mysqli_real_escape_string($con, $_POST['o1']);
    $o2 = mysqli_real_escape_string($con, $_POST['o2']);
    $o3 = mysqli_real_escape_string($con, $_POST['o3']);
    $o4 = mysqli_real_escape_string($con, $_POST['o4']);
    $correct = mysqli_real_escape_string($con, $_POST['correct']);

    if (!in_array($correct, [$o1, $o2, $o3, $o4])) {
        die("Correct answer must match one option exactly.");
    }

    mysqli_query($con, "
        INSERT INTO quiz
        (course_name, semester_name, category_id, level, question,
         option1, option2, option3, option4, correct_option)
        VALUES
        ('$course', '$semester', '$category', '$level', '$question',
         '$o1', '$o2', '$o3', '$o4', '$correct')
    ");

    $msg = "✅ Question added successfully";
}

/* =====================
   DELETE QUESTION
===================== */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($con, "DELETE FROM quiz WHERE id='$id'");
}

/* =====================
   FETCH DATA
===================== */
$courses    = mysqli_query($con, "SELECT * FROM courses ORDER BY course_name");
$semesters  = mysqli_query($con, "SELECT * FROM semesters ORDER BY course_name, semester_name");
$categories = mysqli_query($con, "SELECT * FROM category ORDER BY category_name");

$quizData = mysqli_query($con, "
    SELECT quiz.*, category.category_name
    FROM quiz
    JOIN category ON quiz.category_id = category.id
    ORDER BY quiz.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Add New Question</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Inter',sans-serif;
}

body{
    background:#f4f7fb;
    padding:40px;
}

.container{
    max-width:1100px;
    margin:auto;
    background:#fff;
    border-radius:18px;
    padding:35px;
    box-shadow:0 15px 40px rgba(0,0,0,.08);
}

/* ===== DASHBOARD BUTTON ===== */
.top-bar{
    display:flex;
    justify-content:flex-end;
    margin-bottom:20px;
}

.dashboard-btn{
    background:#111827;
    color:#fff;
    padding:10px 18px;
    border-radius:12px;
    text-decoration:none;
    font-size:14px;
    font-weight:600;
    transition:.2s;
}

.dashboard-btn:hover{
    background:#4f46e5;
    transform:translateY(-2px);
}

h2{
    font-size:22px;
    font-weight:700;
    margin-bottom:25px;
    display:flex;
    align-items:center;
    gap:10px;
}

h2::before{
    content:"+";
    background:#4f46e5;
    color:#fff;
    width:28px;
    height:28px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:50%;
    font-weight:700;
}

/* ===== FORM GRID ===== */
.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:22px;
    margin-bottom:25px;
}

.form-group label{
    font-size:14px;
    font-weight:500;
    margin-bottom:6px;
    display:block;
    color:#374151;
}

select, textarea, input{
    width:100%;
    padding:13px 14px;
    border:1px solid #dbe1f1;
    border-radius:12px;
    font-size:15px;
    outline:none;
}

textarea{
    grid-column:1/3;
    resize:none;
    height:100px;
}

/* ===== OPTIONS ===== */
.options-box{
    background:#f9fafb;
    padding:25px;
    border-radius:16px;
    margin-top:10px;
}

.option{
    display:flex;
    align-items:center;
    gap:12px;
    margin-bottom:15px;
}

.option span{
    width:36px;
    height:36px;
    background:#4f46e5;
    color:#fff;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:600;
}

.option input{
    flex:1;
}

/* ===== BUTTON ===== */
button{
    margin-top:25px;
    padding:14px 32px;
    background:#4f46e5;
    color:#fff;
    border:none;
    border-radius:14px;
    font-size:15px;
    font-weight:600;
    cursor:pointer;
}

/* ===== SUCCESS ===== */
.success{
    background:#e9fbe9;
    color:#166534;
    padding:12px;
    border-radius:12px;
    margin-bottom:20px;
}

/* ===== TABLE ===== */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:40px;
}

th, td{
    padding:14px 0;
    border-bottom:1px solid #eef2ff;
}

.delete{
    color:#dc2626;
    font-weight:600;
    text-decoration:none;
}
</style>
</head>

<body>

<div class="container">

<!-- DASHBOARD BUTTON -->
<div class="top-bar">
    <a href="admindashboard.php" class="dashboard-btn">⬅ Dashboard</a>
</div>

<h2>Add New Question</h2>

<?php if(isset($msg)) echo "<div class='success'>$msg</div>"; ?>

<form method="post">

<div class="form-grid">

<div class="form-group">
<label>Course</label>
<select name="course" required>
    <option value="">Select Course</option>
    <?php while($c=mysqli_fetch_assoc($courses)){ ?>
        <option value="<?= $c['course_name'] ?>"><?= $c['course_name'] ?></option>
    <?php } ?>
</select>
</div>

<div class="form-group">
<label>Semester</label>
<select name="semester" required>
    <option value="">Select Semester</option>
    <?php while($s=mysqli_fetch_assoc($semesters)){ ?>
        <option value="<?= $s['semester_name'] ?>">
            <?= $s['course_name'] ?> - <?= $s['semester_name'] ?>
        </option>
    <?php } ?>
</select>
</div>

<div class="form-group">
<label>Category</label>
<select name="category" required>
    <option value="">Select Category</option>
    <?php while($cat=mysqli_fetch_assoc($categories)){ ?>
        <option value="<?= $cat['id'] ?>"><?= $cat['category_name'] ?></option>
    <?php } ?>
</select>
</div>

<div class="form-group">
<label>Difficulty Level</label>
<select name="level" required>
    <option value="">Select Level</option>
    <option>Easy</option>
    <option>Medium</option>
    <option>Hard</option>
</select>
</div>

<label style="grid-column:1/3;">Question</label>
<textarea name="question" placeholder="Enter The Question..." required></textarea>

</div>

<div class="options-box">
<h3>Answer Options</h3>

<div class="option"><span>A</span><input name="o1" placeholder="Option1" required></div>
<div class="option"><span>B</span><input name="o2" placeholder="Option2" required></div>
<div class="option"><span>C</span><input name="o3" placeholder="Option3" required></div>
<div class="option"><span>D</span><input name="o4" placeholder="Option4" required></div>

<input name="correct" placeholder="Correct answer (exact text)" required>
</div>

<button name="add">Add Question</button>
</form>

<h2 style="margin-top:50px;">All Questions</h2>

<table>
<tr>
<th>ID</th>
<th>Question</th>
<th>Correct</th>
<th>Action</th>
</tr>

<?php while($q=mysqli_fetch_assoc($quizData)){ ?>
<tr>
<td><?= $q['id'] ?></td>
<td><?= htmlspecialchars($q['question']) ?></td>
<td><b><?= htmlspecialchars($q['correct_option']) ?></b></td>
<td>
<a class="delete" href="?delete=<?= $q['id'] ?>" onclick="return confirm('Delete this question?')">Delete</a>
</td>
</tr>
<?php } ?>

</table>

</div>
</body>
</html>