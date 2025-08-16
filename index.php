<?php

include './inc/conn.php';
include './inc/form.php';
include './inc/select.php';
include './inc/db_close.php';


?>

<?php include 'parts/header.php'; ?>

<div class="p-5 mb-4 bg-body-tertiary rounded-3">
  <div class="container-fluid py-5 text-center">
    <img class="img" src="imgaes\download.jpg" alt="whateveryousay">
    <h1 class="display-5 fw-bold">اخسر مع نور</h1>
    <p class="col-md-8 fs-4 mx-auto">
      باقي على فتح التسجيل للسحب على ربح نسخة مجانية من
    </p>
    <h3 id="demo"></h3>


  </div>

  <div class="container">
    <h3>مميزات الاشتراك في السحب</h3>
    <ul class="list-group list-group-flush">
      <li class="list-group-item">المسابقة دي هتاخد من وقتك ومجهودك ومش مضمون تكسب حاجة.</li>
      <li class="list-group-item">في الآخر ممكن تتعب على الفاضي وتلاقي غيرك كسب بالحظ.</li>
      <li class="list-group-item">الجوائز مش قد التعب اللي هتعمله أصلاً.</li>
      <li class="list-group-item">التحضير للمسابقة هيضغط أعصابك وممكن يخليك تكره المجال كله.</li>
      <li class="list-group-item">حتى لو كسبت، الناس هتقول صدفة مش كفاءة.</li>
    </ul>
  </div>
</div>



<div class="container">

  <div class=" rounded-3">
    <div class="container-fluid py-5 text-center">
      <form class="mt-5" action="<?php $_SERVER['PHP_SELF'] ?>" method="POST">
        <h2>ادخل معلوماتك </h2>
        <div class="mb-3">
          <label for="firstname" class="form-label">الإسم الأول</label>
          <input name="firstName" value="<?php echo $firstName ?>" type="text" class="form-control" id="firstname">
          <div class="form-text  error"><?php echo $errors['firstNameError'] ?></div>
        </div>
        <div class="mb-3">
          <label for="lastname" class="form-label">الإسم الأخير</label>
          <input name="lastName" value="<?php echo $lastName ?>" type="text" class="form-control" id="lastname">
          <div class="form-text error"><?php echo $errors['lastNameError'] ?></div>
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">البريد الالكتروني</label>
          <input name="email" value="<?php echo $email ?>" type="text" class="form-control" id="email">
          <div class="form-text error"><?php echo $errors['emailError'] ?></div>
        </div>

        <button name="submit" type="submit" class="btn btn-primary">ارسال المعلومات</button>
      </form>
    </div>
  </div>

  <div class="loader-con">
    <div id="loader">
      <canvas id="circularLoader" width="200" height="200"></canvas>
    </div>
  </div>



  <!-- Button trigger modal -->
  <div class="d-grid gap-2 col-6 mx-auto my-5">
    <button type="button" id="winner" class="btn btn-primary">
      اختيار الرابح
    </button>
  </div>

  <!-- Modal -->
  <div class="modal fade" id="modal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="modalLabel">الرابح في المسابقة</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <?php foreach ($users as $user):  ?>
          <h1 class="modal-body display-3 text-center">
            <?php echo htmlspecialchars($user['firstName']) . ' ' .  htmlspecialchars($user['lastName']) ?></h1>
        <?php endforeach; ?>
      </div>
    </div>
  </div>



  <div id="cards" class="row mb-5 pb-5">


    <div class="col-sm-6">
      <div class="card my-2 bg-light">
        <div class="card-body">
          <h5 class="card-title"></h5>
          <p class="card-text"><?php echo htmlspecialchars($user['email']) ?></p>
        </div>

      </div>
    </div>

  </div>
  <?php include 'parts/footer.php'; ?>