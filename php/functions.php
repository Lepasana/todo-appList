<?php
function actions() {
   insertT();
    deleteT();
    editT();
} 
function insertT(){
   if(!empty($_GET['task'])) {
    $insert = new insert($_GET['task']);
    if($insert->insertTask()){
      echo '<div class=" col-md-9 alert alert-success alert-dismissible fade show" role="alert">
              <strong></strong> You have Inserted Task Successfully.
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>';
    }else{
      echo '<div class=" col-md-9 alert alert-danger alert-dismissible fade show" role="alert">
            <strong></strong> Insert Task Error!  
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
    }
  }
}

function deleteT(){
   if(!empty($_GET['delete'])) {
    $delete = new delete($_GET['delete']);
    if($delete->deleteTask()){
      echo '<div class=" col-md-9 alert alert-warning alert-dismissible fade show" role="alert">
              <strong></strong> You have Deleted Task Successfully.
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>';
    }else{
      echo '<div class=" col-md-9 alert alert-danger alert-dismissible fade show" role="alert">
            <strong></strong> Delete Task Error!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
    }
  }
}

function editT(){
   if(!empty($_GET['edit'])) {
    $edit = new edit($_GET['edit']);
    if($edit->editTask()){
      echo '<div class=" col-md-9 alert alert-info alert-dismissible fade show" role="alert">
              <strong></strong> You have Completed the Task Successfully.
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>';
    }else{
      echo '<div class=" col-md-9 alert alert-danger alert-dismissible fade show" role="alert">
            <strong></strong>  Task Completion Error!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
    }
  }
}

function viewTable() {
  $view = new view();
  $view->viewData();
  $view->viewCompletedData();
}
?>