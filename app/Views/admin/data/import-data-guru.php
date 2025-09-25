<!-- Views/admin/data/import-data-guru.php -->
<?= $this->extend('templates/admin_page_layout') ?>
<?= $this->section('content') ?>
<div class="content">
   <div class="container-fluid">
      <div class="row">
         <div class="col-lg-12 col-md-12">
            <?= view('admin/_messages'); ?>
            <div class="row">
               <div class="col-12 col-xl-8">
                  <div class="card">
                     <div class="card-header card-header-tabs card-header-success">
                        <div class="nav-tabs-navigation">
                           <div class="row">
                              <div class="col-md-6 col-lg-6">
                                 <h4 class="card-title"><b>Import Data Guru</b></h4>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="card-body">
                        <div class="form-group">
                           <div class="dm-uploader-container">
                              <div id="drag-and-drop-zone" class="dm-uploader p-2">
                                 <p class="dm-upload-icon">
                                    <i class="material-icons">cloud_upload</i>
                                 </p>
                                 <h3 class="text-muted">Drag &amp; drop files here</h3>
                                 <div class="btn btn-success mb-5">
                                    <span>Open the file Browser</span>
                                    <input type="file" title='Click to add Files' />
                                 </div>
                              </div>
                           </div>
                           <div class="col-sm-12">
                              <div class="row">
                                 <div id="csv_upload_spinner" class="csv-upload-spinner">
                                    <strong class="text-csv-importing">Importing Guru...</strong>
                                    <strong class="text-csv-import-completed">completed!</strong>
                                    <div class="spinner-bounce">
                                       <div class="bounce1"></div>
                                       <div class="bounce2"></div>
                                       <div class="bounce3"></div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div class="col-sm-12">
                              <div class="row">
                                 <div class="csv-uploaded-files-container">
                                    <ul id="csv_uploaded_files" class="list-group csv-uploaded-files"></ul>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-12 col-xl-4">
                  <div class="card">
                     <div class="card-header card-header-tabs card-header-success">
                        <h4 class="card-title"><b>Help Documents</b></h4>
                        <p class="card-category">documents to generate your CSV file</p>
                     </div>
                     <div class="card-body">
                        <a href="<?= base_url('admin/guru/download-template') ?>" class="btn btn-success btn-block">
                           Download CSV Template
                        </a>
                        <div class="mt-3">
                           <h5>Petunjuk Pengisian:</h5>
                           <ul class="text-muted">
                              <li>NUPTK: Minimal 16 karakter</li>
                              <li>Nama Guru: Nama lengkap guru</li>
                              <li>Jenis Kelamin: 1 = Laki-laki, 2 = Perempuan</li>
                              <li>Alamat: Alamat lengkap guru</li>
                              <li>No HP: Nomor telepon guru</li>
                              <li>Unique Code: Kode RFID (harus tepat 10 karakter dan unik)</li>
                              <li>Tgl Lahir: Format YYYY-MM-DD (contoh: 1980-05-15)</li>
                           </ul>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>

<script>
$(function() {
    // Debugging: Test manual upload first
    $('#drag-and-drop-zone input[type="file"]').on('change', function(e) {
        var file = e.target.files[0];
        if (file) {
            console.log('File selected manually:', file);
            testDirectUpload(file);
        }
    });

    // Konfigurasi dm-uploader dengan debug
    $('#drag-and-drop-zone').dmUploader({
        url: '<?= base_url("admin/guru/generateCSVObjectPost"); ?>',
        multiple: false,
        maxFileSize: 5242880, // 5MB
        extFilter: ["csv"],
        extraData: function(id) {
            var csrfData = {
                '<?= csrf_token() ?>': '<?= csrf_hash(); ?>'
            };
            console.log('CSRF Data:', csrfData);
            return csrfData;
        },
        onDragEnter: function() {
            console.log('Drag enter');
            this.addClass('active');
        },
        onDragLeave: function() {
            console.log('Drag leave');
            this.removeClass('active');
        },
        onNewFile: function(id, file) {
            console.log('New file detected:', {
                id: id,
                name: file.name,
                size: file.size,
                type: file.type
            });
            
            // Reset UI
            $("#csv_upload_spinner").show();
            $("#csv_upload_spinner .spinner-bounce").show();
            $("#csv_upload_spinner .text-csv-importing").show();
            $("#csv_upload_spinner .text-csv-import-completed").hide();
            $("#csv_uploaded_files").empty();
            
            // Basic validation
            if (file.size > 5242880) {
                alert('File terlalu besar. Maksimal 5MB.');
                $("#csv_upload_spinner").hide();
                return false;
            }
            
            if (!file.name.toLowerCase().endsWith('.csv')) {
                alert('File harus berformat CSV.');
                $("#csv_upload_spinner").hide();
                return false;
            }
        },
        onBeforeUpload: function(id) {
            console.log('Before upload - File ID:', id);
        },
        onUploadProgress: function(id, percent) {
            console.log('Upload progress:', percent + '%');
        },
        onUploadSuccess: function(id, response) {
            console.log('Upload success - Raw response:', response);
            console.log('Response type:', typeof response);
            
            try {
                var obj = typeof response === 'string' ? JSON.parse(response) : response;
                console.log('Parsed response:', obj);
                
                if (obj.result == 1) {
                    var numberOfItems = obj.numberOfItems || 0;
                    var txtFileName = obj.txtFileName || "";
                    
                    console.log('Success - Items:', numberOfItems, 'File:', txtFileName);
                    
                    if (numberOfItems > 0) {
                        addCSVItem(numberOfItems, txtFileName, 1);
                    } else {
                        $("#csv_upload_spinner").hide();
                        alert('File CSV kosong atau tidak memiliki data yang valid.');
                    }
                } else {
                    $("#csv_upload_spinner").hide();
                    alert('Gagal memproses file: ' + (obj.message || 'Unknown error'));
                }
            } catch (e) {
                console.error('Error parsing response:', e);
                console.error('Raw response was:', response);
                $("#csv_upload_spinner").hide();
                alert("Error parsing server response: " + e.message);
            }
        },
        onUploadError: function(id, xhr) {
            console.error('Upload error details:', {
                id: id,
                status: xhr.status,
                statusText: xhr.statusText,
                responseText: xhr.responseText,
                readyState: xhr.readyState
            });
            
            $("#csv_upload_spinner").hide();
            
            var errorMessage = 'Upload failed';
            if (xhr.responseText) {
                try {
                    var errorObj = JSON.parse(xhr.responseText);
                    errorMessage = errorObj.error || errorObj.message || errorMessage;
                } catch (e) {
                    errorMessage = xhr.responseText.substring(0, 200);
                }
            }
            
            alert('Upload Error (' + xhr.status + '): ' + errorMessage);
        }
    });
});

// Function untuk test upload manual (debugging)
function testDirectUpload(file) {
    console.log('Testing direct upload...');
    
    var formData = new FormData();
    formData.append('file', file);
    formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
    
    // Log FormData contents
    for (var pair of formData.entries()) {
        console.log('FormData:', pair[0], pair[1]);
    }
    
    $.ajax({
        url: '<?= base_url("admin/guru/generateCSVObjectPost"); ?>',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            console.log('Direct upload success:', response);
        },
        error: function(xhr, status, error) {
            console.error('Direct upload error:', {
                status: xhr.status,
                statusText: xhr.statusText,
                responseText: xhr.responseText,
                error: error
            });
        }
    });
}

function addCSVItem(numberOfItems, txtFileName, index) {
    if (index <= numberOfItems) {
        console.log('Processing item:', index, 'of', numberOfItems);
        
        var data = {
            'txtFileName': txtFileName,
            'index': index,
            '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
        };
        
        $.ajax({
            type: "POST",
            url: '<?= base_url("admin/guru/importCSVItemPost"); ?>',
            data: data,
            dataType: 'json',
            timeout: 30000,
            success: function(response) {
                console.log('Import item success:', response);
                
                var objSub = typeof response === 'string' ? JSON.parse(response) : response;
                
                if (objSub.result == 1 && objSub.guru) {
                    var displayText = objSub.guru.nuptk + ' - ' + objSub.guru.nama_guru;
                    $("#csv_uploaded_files").append(
                        '<li class="list-group-item list-group-item-success">' +
                        '<i class="fa fa-check text-success"></i> ' +
                        objSub.index + '. ' + displayText +
                        '</li>'
                    );
                } else {
                    var errorMsg = objSub.message || 'Error processing item';
                    $("#csv_uploaded_files").append(
                        '<li class="list-group-item list-group-item-danger">' +
                        '<i class="fa fa-times text-danger"></i> ' +
                        objSub.index + '. ' + errorMsg +
                        '</li>'
                    );
                }
                
                if (objSub.index == numberOfItems) {
                    $("#csv_upload_spinner .text-csv-importing").hide();
                    $("#csv_upload_spinner .spinner-bounce").hide();
                    $("#csv_upload_spinner .text-csv-import-completed").css('display', 'block');
                    
                    setTimeout(function() {
                        $("#csv_upload_spinner").fadeOut();
                    }, 3000);
                }
                
                addCSVItem(numberOfItems, txtFileName, index + 1);
            },
            error: function(xhr, status, thrown) {
                console.error('Import item error:', {
                    index: index,
                    status: xhr.status,
                    responseText: xhr.responseText,
                    thrown: thrown
                });
                
                $("#csv_uploaded_files").append(
                    '<li class="list-group-item list-group-item-danger">' +
                    '<i class="fa fa-times text-danger"></i> ' +
                    index + '. Error: ' + (xhr.responseText || thrown) +
                    '</li>'
                );
                
                if (xhr.status >= 500) {
                    $("#csv_upload_spinner").hide();
                    alert('Server error occurred. Check console for details.');
                    return;
                }
                
                addCSVItem(numberOfItems, txtFileName, index + 1);
            }
        });
    }
}

</script>
<?= $this->endSection() ?>