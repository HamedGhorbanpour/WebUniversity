<div class="page-header">
    <h2>ویرایش اطلاعات دانشجو</h2>
    <a href="/students" class="btn btn-link">بازگشت به لیست</a>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="/students/update/<?= $student['id'] ?>" method="POST" class="data-form">
    <div class="form-group">
        <label for="full_name">نام و نام خانوادگی</label>
        <input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars($student['full_name']) ?>">
    </div>

    <div class="form-group">
        <label for="student_code">کد دانشجویی</label>
        <input type="text" id="student_code" name="student_code" value="<?= htmlspecialchars($student['student_code']) ?>">
    </div>

    <div class="form-group">
        <label for="email">ایمیل</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($student['email']) ?>">
    </div>

    <div class="form-group">
        <label for="major">رشته تحصیلی</label>
        <input type="text" id="major" name="major" value="<?= htmlspecialchars($student['major']) ?>">
    </div>

    <div class="form-group">
        <label for="entry_year">سال ورود (شمسی)</label>
        <input type="text" id="entry_year" name="entry_year" value="<?= htmlspecialchars($student['entry_year']) ?>">
    </div>

    <button type="submit" class="btn btn-primary">بروزرسانی</button>
</form>
