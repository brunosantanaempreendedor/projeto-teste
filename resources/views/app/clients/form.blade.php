<div class="form-group"><label>Nome</label><input name="name" class="form-control" value="{{ old('name',$client->name ?? '') }}" required></div>
<div class="form-group"><label>Documento</label><input name="document" class="form-control" value="{{ old('document',$client->document ?? '') }}"></div>
<div class="form-group"><label>Email</label><input name="email" type="email" class="form-control" value="{{ old('email',$client->email ?? '') }}"></div>
<div class="form-group"><label>Telefone</label><input name="phone" class="form-control" value="{{ old('phone',$client->phone ?? '') }}"></div>
