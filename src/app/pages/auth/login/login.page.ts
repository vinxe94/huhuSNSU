import { Component } from '@angular/core';
import { HttpClient, HttpClientModule } from '@angular/common/http';
import { Router, RouterModule } from '@angular/router';
import { FormsModule } from '@angular/forms';
import {
  IonContent,
  IonItem,
  IonIcon,
  IonCheckbox,
  IonButton,
  IonText,
  IonHeader,
  IonToolbar,
  IonTitle
} from '@ionic/angular/standalone';
import { addIcons } from 'ionicons';
import { lockClosedOutline, personOutline, mailOutline } from 'ionicons/icons';

addIcons({
  lockClosedOutline,
  personOutline,
  mailOutline
});

@Component({
  selector: 'app-login',
  templateUrl: './login.page.html',
  styleUrls: ['./login.page.scss'],
  standalone: true,
  imports: [
    IonTitle,
    IonToolbar,
    IonHeader,
    IonContent,
    IonItem,
    IonIcon,
    IonCheckbox,
    IonButton,
    IonText,
    FormsModule,
    HttpClientModule,
    RouterModule
  ]
})
export class LoginPage {
  email = '';
  password = '';
  rememberMe = false;

  constructor(private http: HttpClient, private router: Router) {}

  ngOnInit() {
    const savedEmail = localStorage.getItem('rememberedEmail');
    if (savedEmail) {
      this.email = savedEmail;
      this.rememberMe = true;
    }
  }

  login() {
    if (!this.email || !this.password) {
      alert('Please enter both email and password');
      return;
    }

    this.http.post('/snsu-app/login.php', {
      email: this.email,
      password: this.password
    }).subscribe({
      next: (response: any) => {
        console.log('Login response:', response);
        if (response && response.success) {
          // Save Remember Me
          if (this.rememberMe) {
            localStorage.setItem('rememberedEmail', this.email);
          } else {
            localStorage.removeItem('rememberedEmail');
          }

          alert(response.message || 'Login successful!');
          this.router.navigate(['/home']);
        } else {
          alert(response?.message || 'Invalid login credentials');
        }
      },
      error: (error: any) => {
        console.error('Login error - Full error object:', error);
        console.error('Error status:', error.status);
        console.error('Error statusText:', error.statusText);
        console.error('Error error:', error.error);
        console.error('Error message:', error.message);
        console.error('Error name:', error.name);
        
        let errorMessage = 'Login Failed. Please check your connection or try again later.';
        
        // Handle the case where error.error is {"isTrusted":true} or similar
        if (error.error && typeof error.error === 'object') {
          const errorKeys = Object.keys(error.error);
          if (errorKeys.length === 1 && errorKeys[0] === 'isTrusted') {
            // This is likely a network/CORS error - server not reachable
            errorMessage = 'Cannot connect to server!\n\nPlease check:\n1. PHP server (XAMPP/WAMP) is running\n2. Apache/MySQL services are started\n3. Try accessing: http://localhost/snsu-app/login.php in your browser\n4. If you see JSON (even an error), the server is working';
          } else if (error.error.message) {
            errorMessage = error.error.message;
          } else if (error.error.success === false && error.error.message) {
            errorMessage = error.error.message;
          }
        }
        
        // First, try to get message from error.error (most common case)
        if (error.error && errorMessage === 'Login Failed. Please check your connection or try again later.') {
          if (typeof error.error === 'string') {
            try {
              const parsed = JSON.parse(error.error);
              if (parsed && parsed.message) {
                errorMessage = parsed.message;
              } else if (parsed && typeof parsed === 'object') {
                errorMessage = JSON.stringify(parsed);
              } else {
                errorMessage = error.error;
              }
            } catch (e) {
              // If it's not JSON, use the string itself if it's meaningful
              if (error.error.length > 0 && error.error.length < 200) {
                errorMessage = error.error;
              }
            }
          }
        }
        
        // Check error status for more context
        if (errorMessage === 'Login Failed. Please check your connection or try again later.') {
          if (error.status === 0 || error.status === undefined) {
            errorMessage = 'Cannot connect to server. Possible issues:\n1. PHP server is not running\n2. Wrong URL path\n3. CORS blocking the request\n\nTry: http://localhost/snsu-app/login.php (without devapp/)';
          } else if (error.status === 404) {
            errorMessage = 'Login endpoint not found (404). Try:\n1. http://localhost/snsu-app/login.php\n2. http://localhost/snsu-app/devapp/login.php\n3. Check if PHP server is running';
          } else if (error.status === 500) {
            errorMessage = 'Server error (500). Please check the server logs for details.';
          } else if (error.status >= 500) {
            errorMessage = `Server error (${error.status}). Please try again later.`;
          } else if (error.statusText) {
            errorMessage = `Error: ${error.statusText} (${error.status || 'unknown'})`;
          } else if (error.message) {
            errorMessage = error.message;
          } else if (error.name) {
            errorMessage = `Error: ${error.name}`;
          }
        }
        
        alert(errorMessage);
      }
    });
  }

  forgotPassword() {
    alert('Forgot password feature coming soon.');
  }
}
