<?php
include "dbConnection.php";
class dbOperation extends dbConnection
{
	
	public function count_record($table,$where)
	{
		$sql="";
		$condition="";
		
		foreach($where as $key => $value)
		{
			$condition .= $key."='".$value."' AND ";
		}
		$condition=substr($condition,0,-5);
		$sql .="SELECT COUNT(*) AS total FROM ".$table." WHERE ".$condition;
		//echo $sql;
	
        $result = $this->_conn->query($sql);
        if ($result && $row = $result->fetch_assoc()) {
            return $row['total'];
        }
        return 0;
		
	}

	public function count_record_update($table,$where,$record_id)
	{
		$sql="";
		$condition="";
		
		foreach($where as $key => $value)
		{
			$condition .= $key."='".$value."' AND ";
		}
		$condition=substr($condition,0,-5);
		$sql .="SELECT COUNT(*) AS total FROM ".$table." WHERE ".$condition." AND id!=".$record_id;
		//echo $sql;
	
        $result = $this->_conn->query($sql);
        if ($result && $row = $result->fetch_assoc()) {
            return $row['total'];
        }
        return 0;
		
	}

	public function count_record_all($table)
	{
		$sql="";
		$sql .="SELECT COUNT(*) AS total FROM ".$table;
		//echo $sql;
	
        $result = $this->_conn->query($sql);
        if ($result && $row = $result->fetch_assoc()) {
            return $row['total'];
        }
        return 0;
		
	}

	public function delete_file_from_db($table,$table_colum_name,$file_name,$file_path,$id,$url)
	{
		$utime = date('Y-m-d H:i:s');
		$sql_u = "UPDATE $table SET $table_colum_name='', updated_at='$utime' WHERE id=$id";
		$e_url=$url."?id=".$id;
        if (mysqli_query($this->_conn, $sql_u)) 
        {
			$old_file_path=$file_path.$file_name;
			if (file_exists($old_file_path)) {
                @unlink($old_file_path); // Use @ to suppress warnings
            }
            ?>
			<script>
            	alert("File successfully deleted.");
        	</script>
			<meta http-equiv="refresh" content="0; url=<?php echo $e_url; ?>">
			<?php
        } 
		else
		{
			?>
			<script>
            	alert("Error in delete file.");
        	</script>
			<meta http-equiv="refresh" content="0; url=<?php echo $e_url; ?>">
			<?php
		}

	}

}
?>