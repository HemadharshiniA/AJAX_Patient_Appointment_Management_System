let csrfToken ="";
const form = document.getElementById("appointmentForm");
const table = document.getElementById("appointmentTable");
const message = document.getElementById("message");

window.onload = async() => {
            const response = await fetch("api.php?action=get_csrf");

            const result = await response.json(); 

            csrfToken = result.csrf_token;

            loadAppointments();     //fetch all appointments
        };

function showMessage(text, type) 
   {
        message.innerHTML = text;
        message.className = type;

        setTimeout(() => {
            message.innerHTML = "";
            }, 3000);              // 3 sec
    }

async function loadAppointments() {

    try {
        const response = await fetch("api.php", {
                headers: {"X-CSRF-Token": csrfToken}
                });

        const result = await response.json();

        table.innerHTML = "";

        result.data.forEach(row => {

            table.innerHTML += `

            <tr id="row-${row.id}">

                <td>${row.id}</td>
                <td>${row.patient_name}</td>
                <td>${row.email}</td>
                <td>${row.mobile}</td>
                <td>${row.doctor_name}</td>
                <td>${row.appointment_date}</td>
                <td>${row.appointment_time}</td>

                <td>

                    <select onchange="changeStatus(${row.id}, this.value)">

                        <option
                        ${row.status==="Pending"?"selected":""}>
                        Pending
                        </option>

                        <option
                        ${row.status==="Confirmed"?"selected":""}>
                        Confirmed
                        </option>

                        <option
                        ${row.status==="Cancelled"?"selected":""}>
                        Cancelled
                        </option>

                    </select>

                </td>

                <td>

                    <button  class="edit-btn"  onclick="editAppointment(${row.id})">
                         Edit
                    </button>

                    <button  class="delete-btn"  onclick="deleteAppointment(${row.id})">
                         Delete
                    </button>

                </td>

            </tr>
            `;
        });

    }
    catch(error) {

        showMessage(
            "API Failure",
            "error"
        );

    }
}

form.addEventListener("submit", saveAppointment);

async function saveAppointment(e) {

    e.preventDefault();  //stops page refresh

    const id = document.getElementById("appointment_id").value;

    const method = id ? "PUT" : "POST";

    const data = {

        id: id,

        patient_name: document.getElementById("patient_name").value,

        email: document.getElementById("email").value,

        mobile: document.getElementById("mobile").value,

        doctor_name: document.getElementById("doctor_name").value,

        appointment_date: document.getElementById("appointment_date").value,

        appointment_time: document.getElementById("appointment_time").value,

        csrf_token:csrfToken
    };

    try {
        const response =
          await fetch("api.php",
            {
                method: method,

                headers: {"Content-Type": "application/json"},

                body: JSON.stringify(data)
            }
        );

        const result = await response.json();

        if(result.success){

            showMessage(
                result.message,
                "success"
            );

            form.reset();

            document.getElementById("appointment_id").value = "";

            loadAppointments();

        }
        else{
            showMessage(
                result.message,
                "error"
            );
        }

    }
    catch(error){

        showMessage(
            "Server Error",
            "error"
        );
    }
}

async function editAppointment(id){

    const response = await fetch("api.php",{
             headers: {"X-CSRF-Token": csrfToken}
           });

    const result = await response.json();

    const record = result.data.find(
                item => item.id == id);

    document.getElementById("appointment_id").value = record.id;

    document.getElementById("patient_name").value = record.patient_name;

    document.getElementById("email").value = record.email;

    document.getElementById("mobile").value = record.mobile;

    document.getElementById("doctor_name").value = record.doctor_name;

    document.getElementById("appointment_date").value = record.appointment_date;

    document.getElementById("appointment_time").value = record.appointment_time;

}

async function deleteAppointment(id){

    if(!confirm("Delete Appointment?"))
    {
        return;
    }

    const response = await fetch("api.php",
        {
            method:"DELETE",

            headers:{"Content-Type": "application/json"},

            body: JSON.stringify({
                id: id,
                csrf_token: csrfToken
            })
        }
    );

    const result =  await response.json();

    showMessage(
        result.message,
        result.success ? "success" : "error"
    );

    loadAppointments();    //refresh Appointment List table
    }

async function changeStatus(id,status)
{
    const response = await fetch("api.php",
        {
            method:"PUT",

            headers:{"Content-Type": "application/json"},

            body: JSON.stringify({
                id:id,
                status:status,
                csrf_token: csrfToken
            })
        }
    );

    const result = await response.json();

    if(result.success){

        const row = document.getElementById(`row-${id}`);

        row.classList.add("highlight");

        setTimeout(() => 
        {
            row.classList.remove("highlight");
        },2000);        // 2 sec

    }
}