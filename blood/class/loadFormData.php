<?php

class loadFormData
{
	public function gender(): array {
        return [
            'Male' => 'Male',
            'Female' => 'Female',
        ];
    }

    public function blood_groups(): array {
        return [
            'A+' => 'A+',
            'A-' => 'A-',
            'B+' => 'B+',
            'B-' => 'B-',
            'AB+' => 'AB+',
            'AB-' => 'AB-',
            'O+' => 'O+',
            'O-' => 'O-',
        ];
    }

    public function donor_status(): array {
        return [
            'Active' => 'Active',
            'Inactive' => 'Inactive',
        ];
    }

    public function recipient_status(): array {
        return [
            'Active' => 'Active',
            'Inactive' => 'Inactive',
        ];
    }

    public function request_status(): array {
        return [
            'Pending' => 'Pending',
            'Approved' => 'Approved',
            'Rejected' => 'Rejected',
        ];
    }

    public function admin_status(): array {
        return [
            'Active' => 'Active',
            'Inactive' => 'Inactive',
        ];
    }

    public function age_range(): array {
        $ages = [];
        for ($i = 18; $i <= 65; $i++) {
            $ages[$i] = $i;
        }
        return $ages;
    }

    public function quantity_range(): array {
        $quantities = [];
        for ($i = 1; $i <= 10; $i++) {
            $quantities[$i] = $i . ' Unit' . ($i > 1 ? 's' : '');
        }
        return $quantities;
    }

    public function cities_tamil_nadu(): array {
        return [
            'Chennai' => 'Chennai',
            'Coimbatore' => 'Coimbatore',
            'Madurai' => 'Madurai',
            'Salem' => 'Salem',
            'Tiruchirappalli' => 'Tiruchirappalli',
            'Tirunelveli' => 'Tirunelveli',
            'Vellore' => 'Vellore',
            'Erode' => 'Erode',
            'Thanjavur' => 'Thanjavur',
            'Dindigul' => 'Dindigul',
            'Cuddalore' => 'Cuddalore',
            'Kanchipuram' => 'Kanchipuram',
        ];
    }

    public function priority_levels(): array {
        return [
            'Normal' => 'Normal',
            'Urgent' => 'Urgent',
            'Emergency' => 'Emergency',
        ];
    }

    public function load(array $options, $selected = ''): string {
        $html = '';
        foreach ($options as $value => $label) {
            $isSelected = ($value == $selected) ? 'selected' : '';
            $html .= "<option value='$value' $isSelected>$label</option>\n";
        }
        return $html;
    }

    public function months(): array {
        return [
            '01' => 'January',
            '02' => 'February',
            '03' => 'March',
            '04' => 'April',
            '05' => 'May',
            '06' => 'June',
            '07' => 'July',
            '08' => 'August',
            '09' => 'September',
            '10' => 'October',
            '11' => 'November',
            '12' => 'December',
        ];
    }

    public function years(): array {
        $years = [];
        $currentYear = date("Y");
        for ($i = $currentYear; $i >= $currentYear - 10; $i--) {
            $years[$i] = $i;
        }
        return $years;
    }
}

?>