<!-- includes/scripts.php -->
<script>
    const toggleSidebar = document.getElementById('toggleSidebar');
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('mainContent');

    toggleSidebar.addEventListener('click', () => {
        sidebar.classList.toggle('w-64');
        sidebar.classList.toggle('w-16');
        sidebar.classList.toggle('sidebar-collapsed');
        mainContent.classList.toggle('ml-64');
        mainContent.classList.toggle('ml-16');
        toggleSidebar.innerHTML = sidebar.classList.contains('w-16') 
            ? '<i class="fas fa-angle-right"></i>' 
            : '<i class="fas fa-angle-left"></i>';
    });

    function openModal(modalId) {
        document.getElementById(modalId).classList.remove('hidden');
    }

    function closeModal(modalId) {
        document.getElementById(modalId).classList.add('hidden');
    }

    function deleteClient() {
        alert("Cliente excluído com sucesso!");
        closeModal('deleteModal');
    }
</script>