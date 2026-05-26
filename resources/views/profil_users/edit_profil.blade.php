<x-app-layout>
	<link href="{{asset('css_form.css')}}" rel="stylesheet">
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
	<style>
		.card {
			margin-bottom: 20px;
		}
	</style>
	<div>
		<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
			<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
				<div class="p-6 text-gray-900 dark:text-gray-100">
					<div class="container">
						<section id="breadcrumbs" class="breadcrumbs">
							<div class="container">

								<div class="d-flex justify-content-between align-items-center">
									<h2>Modifier le profil</h2>

								</div>

							</div>
						</section><br><br>
						@foreach($errors->all() as $error)
						<li>{{ $error }}</li>
						@endforeach
						</ul>
						<form action="{{route('update.profil', $user->profile->id)}}" method="POST">
							@csrf

							<div> <label for="First-name"><strong>Nom:</strong></label>
								<input type="text" name="first_name" value="{{$user->profile->first_name}}" required>
							</div>

							<div> <label for="Last-name"><strong>Prenom</strong></label>
								<input type="text" name="last_name" value="{{$user->profile->last_name}}" required>
							</div>

							le numero de Telephone est constitue de 9 chifrre compris entre 0 et 9<br>

							<div>

								<label for="phone-number"><strong>Numéro de téléphone:</strong></label>
								<input type="tel" name="phone" value="{{$user->profile->phone}}" required>
							</div><br>

							<div> <label for="Date_naiss"><strong>DATE DE NAISSANCE</strong></label>
								<input type="date" name="date" value="{{$user->profile->dateNaissance}}">
							</div><br>
							<div> <label for="Sexe"><strong>SEXE</strong></label>
								<select name="sexe">
									<option value="M" {{ $user->profile->sexe == 'M' ? 'selected' : '' }}>Homme</option>
									<option value="F" {{ $user->profile->sexe == 'F' ? 'selected' : '' }}>Femme</option>
								</select><br><br>
								<div> <label for="Pseudo"><strong>PSEUDO :</strong></label> <input type="text" name="pseudo" value="{{$user->profile->pseudo}}">
								</div><br>
							</div><br>




							<input type="submit" value="Modifier" class="btn btn-warning"> <br> <br> <input type="reset" value="Annuler" class="btn btn-danger">
						</form>


					</div>
				</div>
			</div>
		</div>
	</div>
</x-app-layout>