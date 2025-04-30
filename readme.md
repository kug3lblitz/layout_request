# layout request template

This will be a standalone implementation of functionality already present within kitquote - the "requests" section
	- collect information from csr's, send email to engineering
	- pretty much needs to preserve the functionality of kitquote's requests, e.g. comments, see who drawings are claimed by/assigned to,
	track progress, etc. Comments in particular are very helpful, so that needs to be in there.
	- this will probably require its own db, but if I can have this hosted internally rather than on the web, that might be best.

  ## gemini
  I've been directed to create a new application at work to track requests for architectural drawings from customer service to engineering. The application will need to collect specs for the drawing, notify employees in that department of newly arriving requests and comments on those request from customer service. The engineering staff will also need to be able to create comments as well, and obviously the comments should be attributed to the individual user. I'm not sure if it's better to host this on a web server, or to host it on the local company network. Users will need to be able to upload pdfs, pngs, jpgs as well.

  --

  It sounds like you have a well-defined need for a new application to streamline the process of requesting and managing architectural drawings. Let's break down the considerations for hosting and some key features to think about.

  Hosting Decision: Web Server vs. Local Company Network

  This is a crucial first decision, and the best choice depends on your company's specific needs and infrastructure. Here's a breakdown to help you decide:

  Web Server (Cloud-Based or External Hosting):

  Pros:

  Accessibility: Users can access the application from anywhere with an internet connection. This is particularly useful if customer service or engineering teams are in different locations or might need to access the system remotely.
  Scalability: Cloud providers offer easy scalability as your application's usage grows.
  Reduced Burden on Local IT: Less need for your internal IT team to manage the server infrastructure, security, and maintenance (depending on the hosting provider).
  Potentially Higher Reliability: Reputable hosting providers often have robust infrastructure with built-in redundancy.
  Easier Collaboration with External Parties (if needed in the future): If you ever need to involve external contractors or clients in the drawing review process, a web-based application makes this simpler.
  Cons:

  Ongoing Costs: Typically involves recurring subscription fees.
  Security Concerns: While reputable providers have strong security measures, you're still entrusting data to a third party. You'll need to ensure the provider meets your company's security requirements.
  Internet Dependency: Users need a reliable internet connection to access the application.
  Potential Integration Challenges: Integrating with existing internal systems might require more effort depending on the cloud platform and your current infrastructure.
  Local Company Network (On-Premise Hosting):

  Pros:

  Data Control: Your company retains complete control over the data and its physical location, which can be a significant advantage for security-conscious organizations or those with strict compliance requirements.
  Potentially Lower Long-Term Costs: Once the initial infrastructure is set up, the ongoing costs might be lower compared to cloud subscriptions (though you'll still have maintenance and upgrade costs).
  Integration with Existing Systems: Integration with other internal systems might be easier if everything is within the same network.
  No Internet Dependency for Internal Access: Users within the office can access the application even if the internet connection is down.
  Cons:

  Limited Accessibility: Typically only accessible within the company network (unless you set up VPN or other remote access solutions, which adds complexity and potential security risks).
  Scalability Challenges: Scaling the application to handle more users or data might require significant hardware upgrades and IT effort.
  Increased Burden on Local IT: Your IT team will be responsible for server setup, maintenance, security, backups, and updates.
  Potential for Single Point of Failure: If your local server infrastructure has issues, the application will be unavailable.
  Recommendation for Your Scenario:

  Given your requirements for notifications and the potential need for flexibility in the future, a web server (cloud-based hosting) is likely the better option. Here's why:

  Notifications: Web-based applications often have more robust and easier-to-implement notification systems (e.g., push notifications, email integrations).
  Potential for Remote Access: Customer service and engineering might not always be in the same physical location, or individuals might need to work remotely.
  Scalability: As your company grows or the volume of requests increases, a cloud-based solution can adapt more easily.
  However, if your company has strict policies against storing data externally or has a very robust and well-maintained local network infrastructure with dedicated IT staff, then a local network solution could be feasible.

  Key Application Features:

  Regardless of your hosting choice, here are some essential features your application should include:

  Request Submission Form:

  Fields for essential drawing specifications (e.g., project name, address, drawing type, scale, required views, specific instructions).
  Dropdown menus or radio buttons for standardized options.
  Free-text fields for detailed instructions.
  Option to indicate urgency or priority.
  User Authentication and Authorization:

  Secure login system for all users (customer service and engineering).
  Role-based access control to determine what each user can see and do. For example:
  Customer service can submit requests, view the status of their requests, add comments to their requests.
  Engineering can view new requests assigned to them, update the status of requests, upload drawings, and add comments.
  Request Tracking and Management:

  A central dashboard or list to view all requests.
  Filtering and sorting options (e.g., by status, date, department).
  Clear indication of the current status of each request (e.g., "New," "In Progress," "Needs Clarification," "Completed").
  Notification System:

  Real-time or near real-time notifications for engineering when a new request is submitted.
  Notifications for both customer service and engineering when a new comment is added to a request they are involved in.
  Consider email notifications as a backup or for less urgent updates.
  Commenting System:

  A dedicated section for comments on each request.
  Clear attribution of comments to the user who posted them (timestamped).
  Ability for both customer service and engineering to add comments.
  File Upload and Management:

  Secure storage for uploaded files (PDFs, PNGs, JPGs).
  Ability to associate uploaded files with specific requests.
  Consider file size limits.
  Potentially a preview option for uploaded images.
  User Profiles:

  Basic user information (name, department, contact details).
  Audit Log (Optional but Recommended):

  A log of important actions taken within the application (e.g., request submitted, status updated, comment added, file uploaded). This can be helpful for tracking and troubleshooting.
  Technology Considerations:

  You have many options for the technology stack to build this application. Here are a few common approaches:

  Full-Stack Frameworks (e.g., Python/Django, Ruby on Rails, Node.js/Express): These frameworks provide a structured way to build both the front-end and back-end of your application. They often come with built-in features for user authentication, database interaction, and routing.
  Front-End Frameworks/Libraries (e.g., React, Angular, Vue.js) with a Back-End API: This approach separates the user interface from the server-side logic. It can offer more flexibility and a more interactive user experience.
  Low-Code/No-Code Platforms (e.g., Microsoft Power Apps, Google AppSheet, Airtable): These platforms allow you to build applications with minimal or no coding. They might be suitable for simpler applications, but you'll need to evaluate if they can meet all your specific requirements, especially around notifications and complex workflows.
  Next Steps:

  Finalize Hosting Decision: Based on the pros and cons discussed, make a definitive decision on whether to host on a web server or your local network.
  Gather Detailed Requirements: Work closely with both customer service and engineering teams to gather a comprehensive list of their specific needs and workflows.
  Choose Your Technology Stack: Select the programming languages, frameworks, and tools you will use to build the application. Consider your team's existing skills and the complexity of the application.
  Design the User Interface (UI) and User Experience (UX): Plan how users will interact with the application to ensure it's intuitive and efficient.
  Develop the Application: Start building the application based on your requirements and design.
  Test Thoroughly: Conduct thorough testing with users from both departments to identify and fix any bugs or usability issues.
  Deploy the Application: Launch the application to your chosen hosting environment.
  Provide Training and Support: Offer training to users on how to use the new application and provide ongoing support.
