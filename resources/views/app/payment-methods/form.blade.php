<div class="form-group"><label>Nome</label><input name="name" class="form-control" value="{{ old('name',$paymentMethod->name ?? '') }}" required></div>
<div class="checkbox"><label><input type="checkbox" name="active" value="1" {{ old('active',$paymentMethod->active ?? true) ? 'checked' : '' }}> Ativo</label></div>
