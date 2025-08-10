<?php
class insert extends config {
    public $task;

    public function __construct($task) {
        $this->task = $task;
    }

    public function insertTask() {
        $con = $this->con();
        $sql = "INSERT INTO `tbl_todolist` (`item`) VALUES (:task)";
        $data = $con->prepare($sql);
        $data->bindParam(':task', $this->task);
        if($data->execute()){
          return true;
        }else{
          return false;
        }
    }
}
?>
