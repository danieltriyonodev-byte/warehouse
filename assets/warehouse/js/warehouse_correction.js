document.addEventListener('click', function(e){
  if(e.target && e.target.id === 'add-item-row'){
    var tbody = document.querySelector('#transaction-items-table tbody');
    var row = tbody.querySelector('.item-row').cloneNode(true);
    row.querySelectorAll('input').forEach(function(i){i.value='';});
    row.querySelectorAll('select').forEach(function(s){s.selectedIndex=0;});
    tbody.appendChild(row);
  }
  if(e.target && e.target.classList.contains('remove-item-row')){
    var rows = document.querySelectorAll('#transaction-items-table tbody .item-row');
    if(rows.length > 1){ e.target.closest('tr').remove(); }
  }
});
