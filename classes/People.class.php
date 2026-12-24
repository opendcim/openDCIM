<?php
/*
	openDCIM

	This is the main class library for the openDCIM application, which
	is a PHP/Web based data center infrastructure management system.

	This application was originally written by Scott A. Milliken while
	employed at Vanderbilt University in Nashville, TN, as the
	Data Center Manager, and released under the GNU GPL.

	Copyright (C) 2011 Scott A. Milliken

	This program is free software:  you can redistribute it and/or modify
	it under the terms of the GNU General Public License as published
	by the Free Software Foundation, version 3.

	This program is distributed in the hope that it will be useful,
	but WITHOUT ANY WARRANTY; without even the implied warranty of
	MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
	GNU General Public License for more details.

	For further details on the license, see http://www.gnu.org/licenses
*/

class People {
	/*  People:		A merged construct that was previous split into both users (of the system)
					and contacts (users of the data center).  In early versions the security
					model did not allow for easy segregation of data, but at this point with
					the ability to hide data for which a user has no rights, this simplifies
					things greatly.
	*/

	var $PersonID;
	var $UserID;
	var $LastName;
	var $FirstName;
	var $Phone1;
	var $Phone2;
	var $countryCode;
	var $Email;
	var $AdminOwnDevices;
	var $ReadAccess;
	var $WriteAccess;
	var $DeleteAccess;
	var $ContactAdmin;
	var $RackRequest;
	var $RackAdmin;
	var $BulkOperations;
	var $SiteAdmin;
	var $APIKey;
	var $Disabled;
	var $LastActivity;
	var $ExpirationDate;

	function MakeSafe(){
		$this->PersonID=intval($this->PersonID);
		$this->UserID=sanitize($this->UserID);
		$this->LastName=sanitize($this->LastName);
		$this->FirstName=sanitize($this->FirstName);
		$this->Phone1=sanitize($this->Phone1);
		$this->Phone2=sanitize($this->Phone2);
		$this->countryCode=sanitize($this->countryCode);
		$this->Email=sanitize($this->Email);
		$this->AdminOwnDevices=intval($this->AdminOwnDevices);
		$this->ReadAccess=intval($this->ReadAccess);
		$this->WriteAccess=intval($this->WriteAccess);
		$this->DeleteAccess=intval($this->DeleteAccess);
		$this->ContactAdmin=intval($this->ContactAdmin);
		$this->RackRequest=intval($this->RackRequest);
		$this->RackAdmin=intval($this->RackAdmin);
		$this->BulkOperations=intval($this->BulkOperations);
		$this->SiteAdmin=intval($this->SiteAdmin);
		$this->Disabled=intval($this->Disabled);
		$this->ExpirationDate=sanitize($this->ExpirationDate);
		$this->APIKey=sanitize($this->APIKey);
		$this->LastActivity=sanitize($this->LastActivity);
	}
	
	function MakeDisplay(){
		global $locale;

		$this->PersonID=intval($this->PersonID);
		$this->UserID=sanitize($this->UserID);
		$this->LastName=stripslashes((string)$this->LastName);
		$this->FirstName=stripslashes((string)$this->FirstName);
		$this->Phone1=stripslashes((string)$this->Phone1);
		$this->Phone2=stripslashes((string)$this->Phone2);
		$this->countryCode=stripslashes((string)$this->countryCode);
		$this->Email=stripslashes((string)$this->Email);
		$this->AdminOwnDevices=intval($this->AdminOwnDevices);
		$this->ReadAccess=intval($this->ReadAccess);
		$this->WriteAccess=intval($this->WriteAccess);
		$this->DeleteAccess=intval($this->DeleteAccess);
		$this->ContactAdmin=intval($this->ContactAdmin);
		$this->RackRequest=intval($this->RackRequest);
		$this->RackAdmin=intval($this->RackAdmin);
		$this->BulkOperations=intval($this->BulkOperations);
		$this->SiteAdmin=intval($this->SiteAdmin);
		$this->Disabled=intval($this->Disabled);
	}

	static function RowToObject($row){
		$person=new People();
		$person->PersonID=$row["PersonID"] ?? null;
		$person->UserID=$row["UserID"] ?? null;
		$person->LastName=$row["LastName"] ?? null;
		$person->FirstName=$row["FirstName"] ?? null;
		$person->Phone1=$row["Phone1"] ?? null;
		$person->Phone2=$row["Phone2"] ?? null;
		$person->countryCode=$row["countryCode"] ?? null;
		$person->Email=$row["Email"] ?? null;
		$person->AdminOwnDevices=$row["AdminOwnDevices"] ?? null;
		$person->ReadAccess=$row["ReadAccess"] ?? null;
		$person->WriteAccess=$row["WriteAccess"] ?? null;
		$person->DeleteAccess=$row["DeleteAccess"] ?? null;
		$person->ContactAdmin=$row["ContactAdmin"] ?? null;
		$person->RackRequest=$row["RackRequest"] ?? null;
		$person->RackAdmin=$row["RackAdmin"] ?? null;
		$person->BulkOperations=$row["BulkOperations"] ?? null;
		$person->SiteAdmin=$row["SiteAdmin"] ?? null;
		$person->APIKey=$row["APIKey"] ?? null;
		$person->Disabled=$row["Disabled"] ?? null;
		$person->LastActivity=$row["LastActivity"] ?? null;
		$person->ExpirationDate=$row["ExpirationDate"] ?? null;

		$person->MakeDisplay();

		return $person;
	}

	function exec($sql){
		global $dbh;
		return $dbh->exec($sql);
	}

	function query($sql){
		global $dbh;
		return $dbh->query($sql);
	}
	
	function lastID($sql) {
		global $dbh;
		return $dbh->lastInsertID();
	}
	
	function AssignDepartments( $DeptList ) {
		$this->MakeSafe();
		
		$sql = "delete from fac_DeptContacts where ContactID=" . $this->PersonID;
		$this->exec( $sql );
		
		foreach ( $DeptList as $DeptID ) {
			$DeptID = intval( $DeptID );
			$sql = "insert into fac_DeptContacts set ContactID=" . $this->PersonID . ", DeptID=$DeptID";
			$this->exec( $sql );
		}
	}

	function revokeAll() {
		$this->ReadAccess = false;
		$this->WriteAccess = false;
		$this->DeleteAccess = false;
		$this->AdminOwnDevices = false;
		$this->RackRequest = false;
		$this->RackAdmin = false;
		$this->ContactAdmin = false;
		$this->BulkOperations = false;
		$this->SiteAdmin = false;
	}

	function canRead( $Owner ) {
		// If the user has Global rights, don't waste compute cycles on more granular checks
		if ( $this->ReadAccess ) {
			return true;
		}
		
		if ( in_array( $Owner, $this->isMemberOf() ) ) {
			return true;
		} else {
			return false;
		}
	}
	
	function canWrite( $Owner ) {
		// If the user has Global rights, don't wast compute cycles on more granular checks
		if ( $this->WriteAccess ) {
			return true;
		}
		
		if ( in_array( $Owner, $this->isMemberOf() ) && $this->AdminOwnDevices ) {
			return true;
		} else {
			return false;
		}
	}

	function CreatePerson() {
		global $dbh;
		global $config;
		
		$this->MakeSafe();

		if ( ($config->ParameterArray["GDPRCountryIsolation"] ?? false) && $this->countryCode == "" ) {
			$this->countryCode = $config->ParameterArray["DefaultCountry"] ?? '';
		}
		
		$sql="INSERT INTO fac_People SET UserID=\"$this->UserID\", LastName=\"$this->LastName\", 
			FirstName=\"$this->FirstName\", Phone1=\"$this->Phone1\", Phone2=\"$this->Phone2\", 
			countryCode=\"$this->countryCode\", Email=\"$this->Email\", 
			AdminOwnDevices=$this->AdminOwnDevices, ReadAccess=$this->ReadAccess, 
			WriteAccess=$this->WriteAccess, DeleteAccess=$this->DeleteAccess, 
			ContactAdmin=$this->ContactAdmin, RackRequest=$this->RackRequest, 
			RackAdmin=$this->RackAdmin, BulkOperations=$this->BulkOperations, SiteAdmin=$this->SiteAdmin,
			APIKey=\"$this->APIKey\", Disabled=$this->Disabled, ExpirationDate=\"$this->ExpirationDate\";";

		if(!$this->query($sql)){
			$info=$dbh->errorInfo();
			error_log("CreatePerson::PDO Error: " . ($info[2] ?? 'Unknown error') . " SQL=$sql");
			return false;
		}else{
			$this->PersonID = $dbh->lastInsertId();
			(class_exists('LogActions'))?LogActions::LogThis($this):'';
			return $this->PersonID;
		}
	}
	
	static function Current(){
		global $dbh;

		$cperson=new People();

		if(php_sapi_name()=="cli"){
			// If the script is being called from the command line, just give God priveleges and be done with it
			$cperson->UserID="cli_admin";
			$cperson->ReadAccess=true;
			$cperson->WriteAccess=true;
			$cperson->SiteAdmin=true;
			$cperson->Disabled=false;
		}elseif(AUTHENTICATION=="Apache"){
			if(!isset($_SERVER["REMOTE_USER"])){
				return false;
			}
			$cperson->UserID=$_SERVER['REMOTE_USER'];
			$cperson->GetUserRights( true );
		} elseif(AUTHENTICATION=="OIDC" || AUTHENTICATION=="LDAP" || AUTHENTICATION=="Saml"){
			if(!isset($_SESSION['userid'])){
				return false;
			}
			$cperson->UserID=$_SESSION['userid'];
			$cperson->GetUserRights();
		}

		if ( intval($cperson->PersonID)>0 ) {
			$dbh->exec("update fac_People set LastActivity=NOW() where PersonID=".$cperson->PersonID);
		}
		
		return $cperson;
	}

	function DeletePerson() {
		// First step is to redact all entries referencing the user
		LogActions::RedactUser($this->UserID);
		Device::RedactUser($this->UserID);
		BinAudits::RedactUser($this->UserID);
		ProjectMembership::RedactUser($this->UserID);
		Department::RedactUser($this->UserID);

		global $dbh;

		$sql = "delete from fac_People where PersonID=:PersonID";
		$st = $dbh->prepare( $sql );
		$st->execute(array(":PersonID"=>$this->PersonID));

		return;
	}

	function ExpirePeople() {
		global $dbh;

		$sql = "select * from fac_People where ExpirationDate!='0000-00-00' AND ExpirationDate<CURDATE()";
		$st = $dbh->prepare( $sql );
		$st->setFetchMode(PDO::FETCH_CLASS,'People');
		$st->execute();

		while ( $row = $st->fetch() ) {
			error_log("Removing expired account - PersonID: " . $row->PersonID );
			$row->DeletePerson();
		}
	}
	
	function GetDeptsByPerson() {
		$sql="SELECT DeptID FROM fac_DeptContacts WHERE ContactID=" . intval( $this->PersonID );

		$deptList=array();

		if($query=$this->query($sql)){
			foreach($query as $row){
				$n = sizeof( $deptList );
				$deptList[$n]=new Department();
				$deptList[$n]->DeptID = $row["DeptID"];
				$deptList[$n]->GetDeptByID();
			}
		}

		return $deptList;
	}
	
	function GetPerson() {
		$this->MakeSafe();
		
		$sql = "select * from fac_People where PersonID=\"". $this->PersonID . "\"";
		
		$stmt = $this->query( $sql );
		if ( $stmt && ( $row = $stmt->fetch() ) ) {
			foreach( People::RowToObject( $row ) as $prop=>$value ) {
				$this->$prop=$value;
			}

			return true;
		} else {
			// Kick back a blank record if the PersonID was not found
			foreach ( get_object_vars($this) as $prop => $value ) {
				if ( $prop!='PersonID' ) {
					$this->$prop = '';
				}
			}

			return false;
		}
	}
	
	function GetPeopleByDepartment( $DeptID ) {
		$sql = "select * from fac_People where PersonID in (select ContactID from fac_DeptContacts where DeptID=$DeptID) order by LastName ASC, FirstName ASC";
		
		$personList=array();
		if($stmt=$this->query($sql)){
			foreach($stmt as $row){
				$personList[]=People::RowToObject($row);
			}
		}

		return $personList;
	}		
	
	function GetPersonByUserID() {
		$this->MakeSafe();
		
		$sql = "select * from fac_People where ucase(UserID)=ucase(\"" . $this->UserID . "\")";
		
		$stmt = $this->query( $sql );
		if ( $stmt && ( $row = $stmt->fetch() ) ) {
			foreach( People::RowToObject( $row ) as $prop=>$value ) {
				$this->$prop=$value;
			}
			
			return true;
		} else {
			// Kick back a blank record if the UserID was not found
			foreach ( get_object_vars($this) as $prop => $value ) {
				if ( $prop!='UserID' ) {
					$this->$prop = '';
				}
			}
			
			return false;
		}
	}
	
	function GetUserList($indexed=false){
		$sql="SELECT * FROM fac_People ORDER BY LastName ASC, FirstName ASC";
		
		$userList=array();
		if($stmt=$this->query($sql)){
			foreach($stmt as $row){
				if($indexed){
					$userList[$row['PersonID'] ?? null]=People::RowToObject($row);
				}else{
					$userList[]=People::RowToObject($row);
				}
			}
		}

		return $userList;
	}
	
	function GetUserRights( $templateNewUsers = false ) {
		$this->MakeSafe();
		
		/* Set all rights to false just in case the object being called is reused */
		foreach(get_object_vars($this) as $prop => $value){
			if($prop!='LastName' && $prop!='UserID'){
				$this->$prop=false;
			}
		}
		
		// The default for no user in DB
		$this->Disabled = true;

		$sql="SELECT * FROM fac_People WHERE UserID=\"$this->UserID\";";
		
		$stmt=$this->query($sql);
		if($stmt && ($row=$stmt->fetch())){
			foreach(People::RowToObject($row) as $prop => $value){
				$this->$prop=$value;
			}
		} elseif ( $templateNewUsers ) {
			// For Apache Auth, set up a user based upon a template profile if they don't exist in the db already.  If no template exists, just ignore.
			$newPerson = new People;

			$newPerson->UserID = "_DEFAULT_";
			if ( $newPerson->GetPersonByUserID() ) {
				$newPerson->UserID = $this->UserID;
				$newPerson->FirstName="";
				$newPerson->LastName="";
				$newPerson->Email="";
				$newPerson->CreatePerson();
			}
		}

		/* Just in case someone disabled a user, but didn't remove all of their individual rights */
		if($this->Disabled){
			foreach(get_object_vars($this) as $prop => $value){
				if($prop!='Name' && $prop!='UserID'){
					$this->$prop=false;
				}
			}
		}
		
		return;
	}
	
	function isMemberOf(){
		$this->GetUserRights();
		
		$sql="SELECT DeptID FROM fac_DeptContacts WHERE ContactID IN 
			(SELECT PersonID FROM fac_People WHERE UserID=\"$this->UserID\");";

		$deptList=array();
		$deptList[]=0; // This is allowing anyone to use an unassigned rack / device
		if($query=$this->query($sql)){
			foreach($query as $row){
				$deptList[]=$row["DeptID"];
			}
		}

		return $deptList;
	}
	
	function UpdatePerson() {
		$this->MakeSafe();
		$expirationDate = (string)$this->ExpirationDate;
		if ( $expirationDate !== "" ) {
			$expirationTime = strtotime($expirationDate);
			$formattedDate = ($expirationTime !== false) ? date("Y-m-d", $expirationTime) : null;
		} else {
			$formattedDate = null;
		}

		$sql="UPDATE fac_People SET UserID=\"$this->UserID\", LastName=\"$this->LastName\", 
			FirstName=\"$this->FirstName\", Phone1=\"$this->Phone1\", Phone2=\"$this->Phone2\", 
			countryCode=\"$this->countryCode\", Email=\"$this->Email\", 
			AdminOwnDevices=$this->AdminOwnDevices, ReadAccess=$this->ReadAccess, 
			WriteAccess=$this->WriteAccess, DeleteAccess=$this->DeleteAccess, 
			ContactAdmin=$this->ContactAdmin, RackRequest=$this->RackRequest, 
			RackAdmin=$this->RackAdmin, BulkOperations=$this->BulkOperations, SiteAdmin=$this->SiteAdmin,
			APIKey=\"$this->APIKey\", ExpirationDate=\"$formattedDate\", Disabled=$this->Disabled
			WHERE PersonID=$this->PersonID;";
			
		if ( $this->query( $sql ) ) {
			(class_exists('LogActions'))?LogActions::LogThis($this):'';
			return true;
		} else {
			error_log( "Unable to modify record in fac_People with SQL: " . $sql );
			return false;
		}
	}

	function Search($indexedbyid=false,$loose=false){
		// needed to check for the currently logged in user's properties
		global $person;

		// hide the api key to prevent disclosure and the last activity because some internet asshole(adam) cares
		$sensitive=array('APIKEY','LASTACTIVITY');
		$canfilter=(isset($person) && is_object($person) && $person->ContactAdmin);

		$o=array();
		// Store any values that have been added before we make them safe 
		foreach(get_object_vars($this) as $prop => $val){
			if(isset($val)){
				$o[$prop]=$val;
			}
		}

		// Make everything safe for us to search with
		$this->MakeSafe();

		// This will store all our extended sql
		$sqlextend="";
		foreach($o as $prop => $val){
			// Ignore anything that isn't a declared property of this class
			if(!property_exists('People',$prop)){
				continue;
			}
			// prevent an empty sql equals match which would return everything
			if(!$canfilter && in_array(strtoupper($prop),$sensitive)){
				return array();
			}
			extendsql($prop,$this->$prop,$sqlextend,$loose);
		}
		$sql="SELECT * FROM fac_People $sqlextend ORDER BY LastName ASC, FirstName ASC;";
		$peopleList=array();
		if($stmt=$this->query($sql)){
			foreach($stmt as $peopleRow){
				if($indexedbyid){
					$peopleList[$peopleRow["PersonID"] ?? null]=People::RowToObject($peopleRow);
				}else{
					$peopleList[]=People::RowToObject($peopleRow);
				}
			}
		}

		return $peopleList;
	}

	// Make a simple reference to a loose search
	function LooseSearch($indexedbyid=false){
		return $this->Search($indexedbyid,true);
	}
}
?>
