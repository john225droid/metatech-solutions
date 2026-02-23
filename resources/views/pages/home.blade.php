@extends('layouts.app')

@section('content')
    <section class="relative pt-40 pb-20 px-6 overflow-hidden">
        <div class="container mx-auto text-center relative z-10">
            <h1 class="text-5xl md:text-7xl font-black text-white leading-tight mb-6">
                Nous digitalisons les <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-meta-indigo to-meta-emerald">écoles & PME</span>
            </h1>
            <p class="text-xl text-slate-400 max-w-2xl mx-auto mb-10">
                L'expertise technologique au service de la Côte d'Ivoire. Des solutions sur mesure, sécurisées et accessibles.
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="contact" class="px-8 py-4 bg-meta-indigo rounded-xl font-bold hover:bg-indigo-500 transition">Demander un devis</a>
                <a href="portfolio" class="px-8 py-4 bg-slate-800 rounded-xl font-bold border border-slate-700 hover:bg-slate-700 transition">Voir nos projets</a>
            </div>
        </div>
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[600px] h-[300px] bg-meta-indigo/20 blur-[120px] rounded-full"></div>
    </section>

    <section id="solutions" class="py-20 bg-slate-900/50">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold mb-12 text-white">Nos Solutions Digitales</h2>
            <div class="grid md:grid-cols-3 gap-8 text-left">
                <div class="p-8 bg-slate-800/40 border border-slate-700 rounded-3xl">
                    <div class="text-meta-indigo mb-4 font-bold tracking-widest uppercase text-xs">Éducation</div>
                    <h3 class="text-xl font-bold text-white mb-3">Système Scolaire</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">Gestion complète : Inscriptions, notes, bulletins et paiements en ligne.</p>
                </div>
                <div class="p-8 bg-slate-800/40 border border-slate-700 rounded-3xl">
                    <div class="text-meta-emerald mb-4 font-bold tracking-widest uppercase text-xs">Entreprises</div>
                    <h3 class="text-xl font-bold text-white mb-3">Solutions PME</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">CRM, facturation et gestion de stock pour booster votre productivité.</p>
                </div>
                <div class="p-8 bg-slate-800/40 border border-slate-700 rounded-3xl">
                    <div class="text-orange-400 mb-4 font-bold tracking-widest uppercase text-xs">Web</div>
                    <h3 class="text-xl font-bold text-white mb-3">Sur Mesure</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">Besoin d'un site ou d'une plateforme unique ? Nous la codons de A à Z.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="py-20 bg-[#0B1120]">
    <div class="container mx-auto px-6">
        <div class="grid md:grid-cols-3 gap-8">
            <div class="group p-8 rounded-3xl bg-slate-900/50 border border-slate-800 hover:border-meta-indigo/50 transition-all duration-300">
                <div class="mb-6 inline-block p-4 rounded-2xl bg-meta-indigo/10 text-meta-indigo group-hover:scale-110 transition-transform">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">Éducation</h3>
                <p class="text-slate-400">Digitalisation complète : gestion des notes, absences et paiements de scolarité en ligne.</p>
            </div>
            </div>
        </div>
    </section>

    <section id="projets" class="py-20 bg-slate-900/30">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl font-bold text-white text-center mb-12">Nos Réalisations</h2>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($projects as $project)
                    <div class="bg-slate-900 rounded-3xl overflow-hidden border border-slate-800 hover:border-meta-indigo/50 transition-all group">
                        <img src="{{ $project->image_url }}" alt="{{ $project->title }}" class="w-full h-52 object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="p-6">
                            <span class="text-meta-indigo text-xs font-bold uppercase tracking-widest">{{ $project->category }}</span>
                            <h3 class="text-2xl font-bold text-white mt-2">{{ $project->title }}</h3>
                            <p class="text-slate-400 mt-3 text-sm leading-relaxed">
                                {{ $project->description }}
                            </p>
                            <div class="mt-6 pt-4 border-t border-slate-800 flex justify-between items-center">
                                <span class="text-slate-500 text-xs italic">Client : {{ $project->client_name }}</span>
                                <span class="text-meta-indigo font-semibold text-sm">Voir plus →</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-10">
                        <p class="text-slate-500 italic">Aucun projet à afficher pour le moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>



    <section id="contact" class="py-24 bg-meta-dark">
        <div class="container mx-auto px-6">
            <div class="max-w-4xl mx-auto bg-slate-900/50 border border-slate-800 p-8 md:p-12 rounded-3xl shadow-2xl">
                <div class="text-center mb-10">
                    <h2 class="text-3xl font-bold text-white mb-4">Parlez-nous de votre projet</h2>
                    <p class="text-slate-400">Besoin d'une solution pour votre école ou votre entreprise ? On vous répond en moins de 24h.</p>
                </div>
                <form action="{{ route('contact.send') }}" method="POST" class="grid md:grid-cols-2 gap-6">
                    @csrf
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-300">Nom complet</label>
                        <input type="text" name="name" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white focus:border-meta-indigo outline-none transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-300">Email professionnel</label>
                        <input type="email" name="email" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white focus:border-meta-indigo outline-none transition-all">
                    </div>
                    <div class="space-y-2 md:col-span-2">
                        <label class="text-sm font-medium text-slate-300">Type de service</label>
                        <select name="service" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white focus:border-meta-indigo outline-none transition-all">
                            <option>Gestion Scolaire (Éducation)</option>
                            <option>Solution PME (CRM/Facturation)</option>
                            <option>Site Web / Application sur mesure</option>
                        </select>
                    </div>
                    <div class="space-y-2 md:col-span-2">
                        <label class="text-sm font-medium text-slate-300">Votre message</label>
                        <textarea name="message" rows="4" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white focus:border-meta-indigo outline-none transition-all"></textarea>
                    </div>
                    <div class="md:col-span-2">
                        <button type="submit" class="w-full py-4 bg-meta-indigo hover:bg-indigo-500 text-white font-bold rounded-xl shadow-lg shadow-indigo-500/20 transition-all">
                            Envoyer ma demande
                        </button>
                    </div>
                </form>
                @if(session('success'))
                    <div class="mb-6 p-4 bg-meta-emerald/20 border border-meta-emerald/50 text-meta-emerald rounded-xl text-center">
                        {{ session('success') }}
                    </div>
                @endif
            </div>
        </div>
    </section>

    <footer class="bg-[#0B1120] border-t border-slate-800 pt-16 pb-8">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-12 mb-12">
                <div class="col-span-2">
                    <h3 class="text-2xl font-bold text-white mb-6">METATECH<span class="text-meta-indigo">.</span></h3>
                    <p class="text-slate-400 max-w-sm mb-6">
                        Expertise technologique au service de la Côte d'Ivoire. Nous transformons vos idées en solutions numériques performantes.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-slate-500 hover:text-meta-indigo transition-colors">LinkedIn</a>
                        <a href="#" class="text-slate-500 hover:text-meta-indigo transition-colors">Facebook</a>
                        <a href="#" class="text-slate-500 hover:text-meta-indigo transition-colors">WhatsApp</a>
                    </div>
                </div>

                <div>
                    <h4 class="text-white font-bold mb-6">Services</h4>
                    <ul class="space-y-4 text-slate-400 text-sm">
                        <li><a href="#services" class="hover:text-white transition-colors">Digitalisation Scolaire</a></li>
                        <li><a href="#services" class="hover:text-white transition-colors">Solutions PME</a></li>
                        <li><a href="#services" class="hover:text-white transition-colors">Développement Web</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-bold mb-6">Contact</h4>
                    <ul class="space-y-4 text-slate-400 text-sm">
                        <li>Abidjan, Côte d'Ivoire</li>
                        <li>metatech225ci@gmail.com</li>
                        <li>+225 XX XX XX XX</li>
                    </ul>
                </div>
            </div>

            <div class="pt-8 border-t border-slate-800 text-center text-slate-500 text-xs">
                <p>&copy; {{ date('Y') }} MetaTech Solutions. Tous droits réservés. Digitalisation made in Côte d'Ivoire.</p>
            </div>
        </div>
    </footer>
@endsection