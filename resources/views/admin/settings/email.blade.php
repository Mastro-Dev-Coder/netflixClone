<x-admin>
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-white">Impostazioni Email</h1>
            <p class="text-gray-400 mt-1">Configura le impostazioni per l'invio delle email</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            <form action="{{ route('admin.settings.updateEmail') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="bg-gradient-to-br from-gray-900 to-black rounded-2xl border border-gray-800 p-6 mb-6">
                    <h2 class="text-xl font-bold text-white mb-6 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-netflix-red" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                            </path>
                        </svg>
                        Configurazione SMTP
                    </h2>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Mail Driver</label>
                            <select name="mail_mailer"
                                class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-netflix-red">
                                <option value="smtp" class="bg-gray-800"
                                    {{ $settings['mail_mailer'] == 'smtp' ? 'selected' : '' }}>SMTP</option>
                                <option value="sendmail" class="bg-gray-800"
                                    {{ $settings['mail_mailer'] == 'sendmail' ? 'selected' : '' }}>Sendmail</option>
                                <option value="log" class="bg-gray-800"
                                    {{ $settings['mail_mailer'] == 'log' ? 'selected' : '' }}>Log (Debug)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">SMTP Host</label>
                            <input type="text" name="mail_host" value="{{ $settings['mail_host'] }}"
                                class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red"
                                placeholder="smtp.mailgun.org">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">SMTP Port</label>
                            <input type="text" name="mail_port" value="{{ $settings['mail_port'] }}"
                                class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red"
                                placeholder="587">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">SMTP Username</label>
                                <input type="text" name="mail_username" value="{{ $settings['mail_username'] }}"
                                    class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red"
                                    placeholder="username">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">SMTP Password</label>
                                <input type="password" name="mail_password" value="{{ $settings['mail_password'] }}"
                                    class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red"
                                    placeholder="••••••••">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-gray-900 to-black rounded-2xl border border-gray-800 p-6 mb-6">
                    <h2 class="text-xl font-bold text-white mb-6 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-netflix-red" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        Sender
                    </h2>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">From Address</label>
                            <input type="email" name="mail_from_address" value="{{ $settings['mail_from_address'] }}"
                                class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red"
                                placeholder="noreply@example.com">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">From Name</label>
                            <input type="text" name="mail_from_name" value="{{ $settings['mail_from_name'] }}"
                                class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red"
                                placeholder="Netflix Clone">
                        </div>
                    </div>
                </div>

                <button type="submit"
                    class="w-full py-4 rounded-xl bg-netflix-red hover:bg-netflix-red-hover text-white font-bold transition-colors shadow-lg shadow-netflix-red/20">
                    Salva Impostazioni
                </button>
            </form>
        </div>

        <div>
            <div class="bg-gradient-to-br from-gray-900 to-black rounded-2xl border border-gray-800 p-6">
                <h2 class="text-xl font-bold text-white mb-6">Test Email</h2>
                <p class="text-gray-400 text-sm mb-4">Invia un'email di test per verificare la configurazione.</p>
                <form action="{{ route('admin.settings.testEmail') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <input type="email" name="test_email"
                            class="w-full px-4 py-3 bg-black/30 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-netflix-red"
                            placeholder="tua@email.com" required>
                    </div>
                    <button type="submit"
                        class="w-full py-3 rounded-lg bg-green-600 hover:bg-green-700 text-white font-semibold transition-colors">
                        Invia Test
                    </button>
                </form>
            </div>

            <div class="bg-gradient-to-br from-gray-900 to-black rounded-2xl border border-gray-800 p-6 mt-6">
                <h2 class="text-xl font-bold text-white mb-4">Provider Consigliati</h2>
                <div class="space-y-3">
                    <div class="flex items-center text-gray-400 text-sm">
                        <span class="w-2 h-2 bg-blue-500 rounded-full mr-2"></span>
                        Mailgun (Consigliato)
                    </div>
                    <div class="flex items-center text-gray-400 text-sm">
                        <span class="w-2 h-2 bg-red-500 rounded-full mr-2"></span>
                        Amazon SES
                    </div>
                    <div class="flex items-center text-gray-400 text-sm">
                        <span class="w-2 h-2 bg-orange-500 rounded-full mr-2"></span>
                        Mailtrap (Debug)
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin>
