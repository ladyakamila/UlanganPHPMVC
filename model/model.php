<?php 

function findAll()
{
    $sql = "SELECT * FROM informasi";
    $result = $this->connect()->query($sql);
    if ($result->num_rows > 0) {
        while ($data = mysqli-fetch_assoc($result)) {
            $informasi[] = $data;
        }
        return $informasi;
    }
}

?>