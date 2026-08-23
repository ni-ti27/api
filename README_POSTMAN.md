# Postman Guide for LabourChowk API

This README shows how to import and use the provided Postman collections.

## Files Included
- `postman_collection_labourchowk.json`
- `postman_collection_labourchowk_verified.json`
- `postman_environment_labourchowk.json`

## Recommended Setup
1. Open Postman.
2. Import both JSON files:
   - `postman_collection_labourchowk.json`
   - `postman_collection_labourchowk_verified.json`
3. Import the environment file:
   - `postman_environment_labourchowk.json`
4. Select the environment:
   - `LabourChowk - Local`

## Using the variable-based collection
Use this collection when you want:
- dynamic `base_url`
- automatic token extraction
- a reusable environment

### Step 1: Confirm environment values
In Postman:
- Click the eye icon in the environment dropdown.
- Confirm `base_url` is set to:
  - `http://localhost/api/public/api/`
- Confirm `token` is blank.
- Confirm `worker_id` is `1` or replace with your actual worker ID.
- Confirm `employer_id` is `1` or replace with your actual employer ID.

### Step 2: Run `Worker - Login`
- Set valid credentials in the request body.
- Send the request.
- Postman will store the returned JWT in `{{token}}`.

### Step 3: Run protected requests
Use these after login:
- `Get Worker (protected)`
- `Get Worker Applications (protected)`
- `Apply Job (protected)`

### Step 4: Run public requests
These do not require a token:
- `Get All Skills (public)`
- `Get States (public)`
- `Get Districts (public, POST)`

## Using the verified no-variable collection
Use this collection when you want absolute URLs and manual token insertion.

### Step 1: Run `Worker - Login`
- Send the request first.
- Copy the token from the response.

### Step 2: Add the token manually
- For protected requests, replace `<TOKEN>` in the Authorization header with the JWT.

### Step 3: Update IDs if needed
The verified collection uses example IDs such as `1`.
Change these if your database has different values.

## Key endpoints and examples
| Request | URL |
|---|---|
| Worker login | `http://localhost/api/public/api/worker/login` |
| Worker register | `http://localhost/api/public/api/worker/register` |
| Get skills | `http://localhost/api/public/api/get-all-skill` |
| Get states | `http://localhost/api/public/api/states` |
| Get worker | `http://localhost/api/public/api/get-worker/1` |
| Employer login | `http://localhost/api/public/api/employer/login` |
| Employer job post store | `http://localhost/api/public/api/employer/job-post/store` |

## Troubleshooting
- If the request URL is empty, make sure the environment is selected.
- If you get `404`, verify the path exactly matches the route name.
- If you get `401`, ensure the `Authorization` header is exactly:
  - `Bearer <token>`
- If you are using XAMPP, make sure Apache is running and `public/` is accessible.

## Notes
- Use `http://localhost/api/public/api/` for XAMPP.
- Use `http://127.0.0.1:8000/api` if running `php artisan serve`.
- The verified collection is ready to use without environment variables.
