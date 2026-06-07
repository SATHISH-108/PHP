<div style="height:100vh; background:gray;">
    <form method="POST" action="/contact-us-data">
        @csrf     <!-- Token for security to prevent cross-site request forgery (CSRF) attacks -->
        <p>This is a contact page</p>
        <p> User name</p>
        <input type="text" placeholder="Enter your name" name="u_name" />
        <p>Email</p>
        <input type="email" placeholder="Enter your email" name="email_add"/>
        <p>Phone number</p>
        <input type="text" placeholder="Enter your phone number" name="ph_num"/>
<button type="submit">Submit</button>
</div>