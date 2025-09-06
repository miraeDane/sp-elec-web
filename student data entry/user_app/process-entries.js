let displayData = async () => {
  try {
    let res = await fetch("get-data.php");
    let output = await res.json();
    console.log(output);

    let colleges = output.collegeresult;
    let programs = output.programsresult;
    

    function populateColleges() {
      let collegeSelect = document.getElementById("collegeid");
      colleges.forEach((college) => {
        let option = document.createElement("option");
        option.value = college.collid;
        option.textContent = college.collfullname;
        collegeSelect.appendChild(option);
      });
    }

    populateColleges();

    

    function populatePrograms(selectedCollegeId) {
      let programSelect = document.getElementById("program");
      programSelect.innerHTML =
        "<option disabled selected>----------- Select Program -----------</option>";

      let filteredPrograms = programs.filter(
        (program) => program.progcollid === selectedCollegeId
      );
      filteredPrograms.forEach((program) => {
        let option = document.createElement("option");
        option.value = program.progid;
        option.textContent = program.progfullname;
        programSelect.appendChild(option);
      });
    }


    document.getElementById("collegeid").addEventListener("change", function () {
        let selectedCollegeId = parseInt(this.value);
        populatePrograms(selectedCollegeId);
      });




  } catch (error) {
    console.log("error" + error.message);
  }
};


displayData();

document.addEventListener("DOMContentLoaded", () => {
  let navItems = document.querySelectorAll('.nav-pills li');

  const highlightActiveTab = () => {
    let currentUrl = window.location.href.toLowerCase();
    
    navItems.forEach(item => {
      let tabLink = item.querySelector('a').getAttribute('href');
      
      if (currentUrl.includes(tabLink)) {
        item.classList.add('active');
      } else {
        item.classList.remove('active');
      }
    });
  };

  highlightActiveTab();

});


