<?php

class dbConnection 
{
	public $_conn;

	public function __construct()
	{
		$this->_conn=mysqli_connect("localhost","root","","blood_donor");
		
		if(!$this->_conn)
		{
			die("Error in Connect database"); 	
		}
		else
		{
			//echo "connect Sucessfully";
		}
	}
		
    public function clean_input($data) {
    $data = trim($data);                        // Remove whitespace
    $data = stripslashes($data);                // Remove backslashes
    $data = htmlspecialchars($data);            // Convert HTML characters
    return mysqli_real_escape_string($this->_conn, $data);  // Escape for SQL
    }

	public function __destruct()
	{
		//mysqli_close($this->con);
		//echo "close Sucessfully";
	}

}



?>