let displayData = async () => {
    try {
      let res = await fetch("get-data.php");
      let output = await res.json();
      console.log(output);

      let departments = output.departmentsresult;
      let colleges = output.collegeresult;
  
     
      function populateCollegeID() {
        let collegeSelect = document.getElementById("progcollegeid");
        colleges.forEach((college) => {
          let option = document.createElement("option");
          option.value = college.collid;
          option.textContent = college.collfullname;
          collegeSelect.appendChild(option);
        });
      }
  
      populateCollegeID();
  
     
      function populateDepartments(selectedDeptcollid) {
        let deptSelect = document.getElementById("department");
        deptSelect.innerHTML =
          "<option disabled selected>----------- Select Department -----------</option>";
  
        let filteredDepts = departments.filter(
          (department) => department.deptcollid === selectedDeptcollid
        );
        filteredDepts.forEach((department) => {
          let option = document.createElement("option");
          option.value = department.deptid;
          option.textContent = department.deptfullname;
          deptSelect.appendChild(option);
        });
      }

  
        document.getElementById("progcollegeid").addEventListener("change", function () {
          let selectedProgCollegeId = parseInt(this.value);
          populateDepartments(selectedProgCollegeId);
        });
  
  
  
    } catch (error) {
      console.log("error" + error.message);
    }
  };
  
  
  displayData();
  