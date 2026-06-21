<div class="page-header">
    <h2>لیست دانشجویان</h2>
    <a href="/students/create" class="btn btn-primary">+ افزودن دانشجو</a>
</div>

<?php if (!empty($success)): ?>
    <div class="alert alert-success">
        <?php
        $messages = [
            'created' => 'دانشجو با موفقیت اضافه شد.',
            'updated' => 'اطلاعات دانشجو با موفقیت بروزرسانی شد.',
            'deleted' => 'دانشجو با موفقیت حذف شد.',
        ];
        echo $messages[$success] ?? 'عملیات با موفقیت انجام شد.';
        ?>
    </div>
<?php endif; ?>

<form action="/students" method="GET" class="search-form">
    <input type="text" name="search" placeholder="جستجو بر اساس نام، ایمیل یا کد دانشجویی..."
           value="<?= htmlspecialchars($search) ?>">
    <button type="submit" class="btn btn-secondary">جستجو</button>
    <?php if ($search !== ''): ?>
        <a href="/students" class="btn btn-link">حذف فیلتر</a>
    <?php endif; ?>
</form>

<?php if (empty($students)): ?>
    <p class="empty-state">هیچ دانشجویی یافت نشد.</p>
<?php else: ?>
    <table class="data-table">
        <thead>
        <tr>
            <th>#</th>
            <th>نام و نام خانوادگی</th>
            <th>کد دانشجویی</th>
            <th>ایمیل</th>
            <th>رشته تحصیلی</th>
            <th>سال ورود</th>
            <th>عملیات</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($students as $student): ?>
            <tr>
                <td><?= htmlspecialchars($student['id']) ?></td>
                <td><?= htmlspecialchars($student['full_name']) ?></td>
                <td><?= htmlspecialchars($student['student_code']) ?></td>
                <td><?= htmlspecialchars($student['email']) ?></td>
                <td><?= htmlspecialchars($student['major']) ?></td>
                <td><?= htmlspecialchars($student['entry_year']) ?></td>
                <td class="actions">
                    <a href="/students/edit/<?= $student['id'] ?>" class="btn btn-small btn-edit">ویرایش</a>
                    <form action="/students/delete/<?= $student['id'] ?>" method="POST" class="inline-form"
                          onsubmit="return confirm('آیا از حذف این دانشجو مطمئن هستید؟');">
                        <button type="submit" class="btn btn-small btn-delete">حذف</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
