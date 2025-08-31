@extends('layouts.web-layout')

@section('title', 'Contact')

@section('content')

    <section class="bg-gradient-to-br from-green-50 to-green-100 py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-foreground mb-4">Get in Touch</h1>
            <p class="text-lg text-muted-foreground">
                Have a question about a recipe or want to share your cooking experience? We'd love to hear from you!
            </p>
        </div>
    </section>

    <section class="py-16">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Contact Form -->
                <div class="lg:col-span-2">
                    <div class="card">
                        <div class="p-6 border-b border-border">
                            <h2 class="text-2xl font-semibold">Send us a Message</h2>
                        </div>
                        <div class="p-6">
                            <form id="contactForm" class="space-y-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label for="name" class="label">Full Name</label>
                                        <input type="text" id="name" name="name" class="input" required>
                                    </div>
                                    <div>
                                        <label for="email" class="label">Email Address</label>
                                        <input type="email" id="email" name="email" class="input" required>
                                    </div>
                                </div>
                                
                                <div>
                                    <label for="subject" class="label">Subject</label>
                                    <input type="text" id="subject" name="subject" class="input" required>
                                </div>
                                
                                <div>
                                    <label for="message" class="label">Message</label>
                                    <textarea id="message" name="message" rows="6" class="textarea" required></textarea>
                                </div>
                                
                                <button type="submit" class="btn-primary text-lg px-8 py-3 w-full flex items-center justify-center">
                                    <i data-lucide="send" class="h-4 w-4 mr-2"></i>
                                    Send Message
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="space-y-6">
                    <div class="card">
                        <div class="p-6 border-b border-border">
                            <h3 class="text-lg font-semibold">Contact Information</h3>
                        </div>
                        <div class="p-6 space-y-4">
                            <div class="flex items-center space-x-3">
                                <i data-lucide="mail" class="h-5 w-5 text-primary"></i>
                                <div>
                                    <p class="font-medium">Email</p>
                                    <p class="text-muted-foreground">chef@kitchen.com</p>
                                </div>
                            </div>
                            
                            <div class="flex items-center space-x-3">
                                <i data-lucide="phone" class="h-5 w-5 text-primary"></i>
                                <div>
                                    <p class="font-medium">Phone</p>
                                    <p class="text-muted-foreground">+1 (555) 123-4567</p>
                                </div>
                            </div>
                            
                            <div class="flex items-center space-x-3">
                                <i data-lucide="map-pin" class="h-5 w-5 text-primary"></i>
                                <div>
                                    <p class="font-medium">Address</p>
                                    <p class="text-muted-foreground">
                                        123 Culinary Street<br>
                                        New York, NY 10001
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="p-6 border-b border-border">
                            <h3 class="text-lg font-semibold">Business Hours</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-2">
                                <div class="flex items-center space-x-3">
                                    <i data-lucide="clock" class="h-5 w-5 text-primary"></i>
                                    <div>
                                        <p class="font-medium">Response Time</p>
                                        <p class="text-muted-foreground">Usually within 24 hours</p>
                                    </div>
                                </div>
                                <div class="mt-4 space-y-1 text-sm">
                                    <div class="flex justify-between">
                                        <span>Monday - Friday:</span>
                                        <span class="text-muted-foreground">9:00 AM - 6:00 PM</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>Saturday:</span>
                                        <span class="text-muted-foreground">10:00 AM - 4:00 PM</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>Sunday:</span>
                                        <span class="text-muted-foreground">Closed</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-center mb-12">Frequently Asked Questions</h2>
            
            <div class="space-y-4">
                <div class="card">
                    <div class="p-6">
                        <button class="w-full text-left font-semibold flex items-center justify-between" onclick="toggleFaq(1)">
                            <span>How do I substitute ingredients in recipes?</span>
                            <i data-lucide="chevron-down" class="h-5 w-5 transition-transform" id="icon-1"></i>
                        </button>
                        <div id="faq-1" class="mt-4 text-muted-foreground hidden">
                            Most recipes allow for simple substitutions. For baking, stick to the measurements closely. For cooking, you can substitute similar ingredients (like herbs or spices) to taste. When in doubt, reach out to us!
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="p-6">
                        <button class="w-full text-left font-semibold flex items-center justify-between" onclick="toggleFaq(2)">
                            <span>Do you offer cooking classes?</span>
                            <i data-lucide="chevron-down" class="h-5 w-5 transition-transform" id="icon-2"></i>
                        </button>
                        <div id="faq-2" class="mt-4 text-muted-foreground hidden">
                            Yes! Chef Marco offers both online and in-person cooking classes. Contact us for more information about upcoming sessions and private lessons.
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="p-6">
                        <button class="w-full text-left font-semibold flex items-center justify-between" onclick="toggleFaq(3)">
                            <span>Can I request a specific recipe?</span>
                            <i data-lucide="chevron-down" class="h-5 w-5 transition-transform" id="icon-3"></i>
                        </button>
                        <div id="faq-3" class="mt-4 text-muted-foreground hidden">
                            Absolutely! We love hearing from our community. Send us your recipe requests and we'll do our best to create professional versions with detailed instructions.
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="p-6">
                        <button class="w-full text-left font-semibold flex items-center justify-between" onclick="toggleFaq(4)">
                            <span>Are nutrition facts available for recipes?</span>
                            <i data-lucide="chevron-down" class="h-5 w-5 transition-transform" id="icon-4"></i>
                        </button>
                        <div id="faq-4" class="mt-4 text-muted-foreground hidden">
                            We're working on adding detailed nutrition information to all our recipes. Currently, some recipes include basic nutritional guidelines. Full nutrition facts will be available soon!
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection