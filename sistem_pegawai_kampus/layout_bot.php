    </main>
</div>
<!-- Bootstrap 5 JS (external library - persyaratan j) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- jQuery (persyaratan j) -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<!-- DataTables JS (external library - persyaratan j) -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
$(function(){
    $('.dt').DataTable({
        language:{ url:'//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json' },
        pageLength: 10
    });
});
</script>
</body>
</html>
