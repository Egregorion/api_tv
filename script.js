let searchInput = document.querySelector("#search");
let resultsList = document.querySelector("#results");

searchInput.addEventListener("keyup", async function(){
    let search = searchInput.value;
    resultsList.innerHTML = ""; // Clear previous results
    if(search != ""){
        try{
            let response = await fetch('traitement.php', {
                method: "post",
                headers: {
                    "Content-Type": "application/json",
                },
                body: JSON.stringify({
                    query: search
                })
            })
            let data = await response.json();
            resultsList.innerHTML = ""; // Clear previous results
            data.forEach(item => {
                let li = document.createElement("li");
                li.textContent = item;
                resultsList.appendChild(li);
                li.addEventListener("click", function(){
                    searchInput.value = item; // Set input value to clicked item
                    resultsList.innerHTML = ""; // Clear results after selection
                });
            });
        }catch(error){
            console.error('erreur pendant le chargement des données'); 
        }
    }
});
