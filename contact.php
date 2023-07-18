<?php

	include_once('layouts/header.php');

    if (!empty($_POST)) {
        $first_name = getPost("first_name");
        $last_name = getPost("last_name");
		$email = getPost("email");
		$phone_number = getPost("phone_number");
		$subject_name = getPost("subject_name");
		$note = getPost("note");

		$created_at = $updated_at = date('Y-m-d H:i:s');
        $sql = "INSERT INTO feedback(firstname,	lastname, email, phone_number, subject_name, note,	status,	created_at,	updated_at	
        ) VALUES ('$first_name',' $last_name', '$email', '$phone_number',' $subject_name','$note', 0,	'$created_at','$updated_at'	)";
        execute($sql);
    }
?>
<!-- body -->
<link rel="stylesheet" href="css/styles.css">
<div class="container py-5 h-100">

 
          <form  method="post" >

            <div class="row g-0">
              <div class="col-md-6">
                <div class="p-5" >
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                            <input required="true" type="text" class="form-control" id="usr" name="first_name" placeholder="Nhập tên">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                            <input required="true" type="text" class="form-control" id="usr" name="last_name" placeholder="Nhập họ">
                            </div>

                        </div>
                    </div>
				<div class="form-group">
				  <input required="true" type="tel" class="form-control" id="phone"name="phone" placeholder="Nhập sdt">
				</div>
                <div class="form-group">
				  <input type="text" class="form-control" id="subject_name" name="subject_name" placeholder="Nhập chủ đề">
				</div>
                <div class="form-group">
                  <textarea class="form-group"  name="note" cols="40" rows="3" placeholder="Nhập nội dung"></textarea>
				</div>
                </div>
              
<button class="btn btn-dark btn-block btn-lg"> gửi</button>


            </div>
            
            

                    
              <div class="col-md-6">
                <div class="p-5" >



<div class="col-md-6">

        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3724.750147098036!2d105.8672323757235!3d21.00265028064012!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3135ac06d3194f45%3A0x9054fa0c555cc55b!2zNjIzIE1pbmggS2hhaSwgVsSpbmggVHV5LCBIYWkgQsOgIFRyxrBuZywgSMOgIE7hu5lpLCBWaeG7h3QgTmFt!5e0!3m2!1svi!2s!4v1689678874663!5m2!1svi!2s" width="300%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe> 
        
                       
        </div>    
</div>

              </div>
              </div>
            </div>
            </form> 

          </div>
        </div>
      </div>
    </div>

</div>

<?php
	include_once('layouts/footer.php');
?>