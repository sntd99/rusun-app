@if(session('success'))
<script>
Swal.fire({
  icon: 'success',
  title: 'Berhasil',
  text: @json(session('success')),
  timer: 1800,
  showConfirmButton: false
});
</script>
@endif

@if($errors->any())
<script>
Swal.fire({
  icon: 'error',
  title: 'Gagal',
  html: `{!! implode('<br>', $errors->all()) !!}`
});
</script>
@endif
