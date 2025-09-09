<?php 

function findAll()
{
    $sql = "SELECT * FROM informasi";
    $result = $this->connect()->query($sql);

}

?>