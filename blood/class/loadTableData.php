<?php
include_once "dbOperation.php";

class loadTableData extends dbOperation
{
	public function list_donors_content()
	{
		$sql_v="SELECT * FROM donors ORDER BY id DESC";
        $results_v=mysqli_query($this->_conn,$sql_v);
		return $results_v;
	}

	public function list_recipients_content()
	{
		$sql_v="SELECT * FROM recipients ORDER BY id DESC";
        $results_v=mysqli_query($this->_conn,$sql_v);
		return $results_v;
	}

	public function list_blood_inventory_content()
	{
		$sql_v="SELECT * FROM blood_inventory ORDER BY blood_group";
        $results_v=mysqli_query($this->_conn,$sql_v);
		return $results_v;
	}

	public function list_blood_requests_content()
	{
		$sql_v="SELECT br.*, r.name as recipient_name, r.contact as recipient_contact FROM blood_requests br JOIN recipients r ON br.recipient_id = r.id ORDER BY br.id DESC";
        $results_v=mysqli_query($this->_conn,$sql_v);
		return $results_v;
	}

	public function get_donor_name_by_id($_conn,$id)
	{
		 $sql_s="SELECT * FROM donors WHERE id=$id limit 1";
       
		$result = $_conn->query($sql_s);
        $row = $result->fetch_assoc();
		if($row)
		{
			$v=$row['name'];
			return $v;
		}
		else
		{
			return "UNKNOWN";
		}
	}

	public function get_recipient_name_by_id($_conn,$id)
	{
		 $sql_s="SELECT * FROM recipients WHERE id=$id limit 1";
       
		$result = $_conn->query($sql_s);
        $row = $result->fetch_assoc();
		if($row)
		{
			$v=$row['name'];
			return $v;
		}
		else
		{
			return "UNKNOWN";
		}
	}

	public function get_blood_inventory_quantity($_conn,$blood_group)
	{
		 $sql_s="SELECT quantity FROM blood_inventory WHERE blood_group='$blood_group' limit 1";
       
		$result = $_conn->query($sql_s);
        $row = $result->fetch_assoc();
		if($row)
		{
			return $row['quantity'];
		}
		else
		{
			return 0;
		}
	}

	public function get_total_donors($_conn)
	{
		$sql_s="SELECT COUNT(*) as total FROM donors WHERE status='Active'";
		$result = $_conn->query($sql_s);
        $row = $result->fetch_assoc();
		return $row['total'];
	}

	public function get_total_recipients($_conn)
	{
		$sql_s="SELECT COUNT(*) as total FROM recipients WHERE status='Active'";
		$result = $_conn->query($sql_s);
        $row = $result->fetch_assoc();
		return $row['total'];
	}

	public function get_total_blood_units($_conn)
	{
		$sql_s="SELECT SUM(quantity) as total FROM blood_inventory";
		$result = $_conn->query($sql_s);
        $row = $result->fetch_assoc();
		return $row['total'] ? $row['total'] : 0;
	}

	public function get_pending_requests($_conn)
	{
		$sql_s="SELECT COUNT(*) as total FROM blood_requests WHERE status='Pending'";
		$result = $_conn->query($sql_s);
        $row = $result->fetch_assoc();
		return $row['total'];
	}

	public function get_donors_by_blood_group($_conn, $blood_group)
	{
		$sql_s="SELECT * FROM donors WHERE blood_group='$blood_group' AND status='Active' ORDER BY last_donation ASC";
		$result = $_conn->query($sql_s);
		return $result;
	}

	public function update_blood_inventory($_conn, $blood_group, $quantity_change)
	{
		$sql_u="UPDATE blood_inventory SET quantity = quantity + $quantity_change WHERE blood_group='$blood_group'";
		return mysqli_query($_conn, $sql_u);
	}
}

?>