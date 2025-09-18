<?php
require_once '../classloader.php';

if (isset($_POST['insertNewUserBtn'])) {
	$username = htmlspecialchars(trim($_POST['username']));
	$email = htmlspecialchars(trim($_POST['email']));
	$contact_number = htmlspecialchars(trim($_POST['contact_number']));
	$password = trim($_POST['password']);
	$confirm_password = trim($_POST['confirm_password']);

	if (!empty($username) && !empty($email) && !empty($password) && !empty($confirm_password)) {

		if ($password == $confirm_password) {

			if (!$userObj->usernameExists($username)) {

				if ($userObj->registerUser($username, $email, $password, $contact_number)) {
					header("Location: ../login.php");
				} else {
					$_SESSION['message'] = "An error occured with the query!";
					$_SESSION['status'] = '400';
					header("Location: ../register.php");
				}
			} else {
				$_SESSION['message'] = $username . " as username is already taken";
				$_SESSION['status'] = '400';
				header("Location: ../register.php");
			}
		} else {
			$_SESSION['message'] = "Please make sure both passwords are equal";
			$_SESSION['status'] = '400';
			header("Location: ../register.php");
		}
	} else {
		$_SESSION['message'] = "Please make sure there are no empty input fields";
		$_SESSION['status'] = '400';
		header("Location: ../register.php");
	}
}

if (isset($_POST['loginUserBtn'])) {
	$email = trim($_POST['email']);
	$password = trim($_POST['password']);

	if (!empty($email) && !empty($password)) {

		if ($userObj->loginUser($email, $password)) {
			header("Location: ../index.php");
		} else {
			$_SESSION['message'] = "Username/password invalid";
			$_SESSION['status'] = "400";
			header("Location: ../login.php");
		}
	} else {
		$_SESSION['message'] = "Please make sure there are no empty input fields";
		$_SESSION['status'] = '400';
		header("Location: ../login.php");
	}
}

if (isset($_GET['logoutUserBtn'])) {
	$userObj->logout();
	header("Location: ../index.php");
}

if (isset($_POST['updateUserBtn'])) {
	$contact_number = htmlspecialchars($_POST['contact_number']);
	$bio_description = htmlspecialchars($_POST['bio_description']);
	if ($userObj->updateUser($contact_number, $bio_description, $_SESSION['user_id'])) {
		header("Location: ../profile.php");
	}
}

if (isset($_POST['insertOfferBtn'])) {
	$user_id = $_SESSION['user_id'];
	$proposal_id = $_POST['proposal_id'];
	$description = htmlspecialchars($_POST['description']);

	// Check if user has already submitted an offer for this proposal
	if ($offerObj->hasUserOfferedForProposal($user_id, $proposal_id)) {
		$_SESSION['message'] = "Error: You have already submitted an offer for this proposal.";
		$_SESSION['status'] = '400';
		header("Location: ../index.php");
		exit();
	}

	// Create the offer if no duplicate exists
	if ($offerObj->createOffer($user_id, $description, $proposal_id)) {
		$_SESSION['message'] = "Offer submitted successfully!";
		$_SESSION['status'] = '200';
		header("Location: ../index.php");
	} else {
		$_SESSION['message'] = "Failed to submit offer. Please try again.";
		$_SESSION['status'] = '400';
		header("Location: ../index.php");
	}
}

if (isset($_POST['updateOfferBtn'])) {
	$description = htmlspecialchars($_POST['description']);
	$offer_id = $_POST['offer_id'];
	if ($offerObj->updateOffer($description, $offer_id)) {
		$_SESSION['message'] = "Offer updated successfully!";
		$_SESSION['status'] = '200';
		header("Location: ../index.php");
	}
}

if (isset($_POST['deleteOfferBtn'])) {
	$offer_id = $_POST['offer_id'];
	if ($offerObj->deleteOffer($offer_id)) {
		$_SESSION['message'] = "Offer deleted successfully!";
		$_SESSION['status'] = '200';
		header("Location: ../index.php");
	}
}

// Admin: Create Category
if (isset($_POST['createCategoryBtn'])) {
	if (!$userObj->isAdmin()) {
		$_SESSION['status'] = '400';
		$_SESSION['message'] = 'Error: Unauthorized action.';
		header('Location: ../index.php');
		exit();
	}
	$name = htmlspecialchars(trim($_POST['name']));
	if (empty($name)) {
		$_SESSION['status'] = '400';
		$_SESSION['message'] = 'Error: Category name is required.';
		header('Location: ../index.php');
		exit();
	}
	if ($categoryObj->createCategory($name)) {
		$_SESSION['status'] = '200';
		$_SESSION['message'] = 'Category created successfully!';
	} else {
		$_SESSION['status'] = '400';
		$_SESSION['message'] = 'Error: Failed to create category.';
	}
	header('Location: ../index.php');
}

// Admin: Create Subcategory
if (isset($_POST['createSubcategoryBtn'])) {
	if (!$userObj->isAdmin()) {
		$_SESSION['status'] = '400';
		$_SESSION['message'] = 'Error: Unauthorized action.';
		header('Location: ../index.php');
		exit();
	}
	$category_id = isset($_POST['category_id']) ? (int)$_POST['category_id'] : 0;
	$name = htmlspecialchars(trim($_POST['name']));
	if (empty($name) || $category_id <= 0) {
		$_SESSION['status'] = '400';
		$_SESSION['message'] = 'Error: Subcategory name and category are required.';
		header('Location: ../index.php');
		exit();
	}
	if ($categoryObj->createSubcategory($category_id, $name)) {
		$_SESSION['status'] = '200';
		$_SESSION['message'] = 'Subcategory created successfully!';
	} else {
		$_SESSION['status'] = '400';
		$_SESSION['message'] = 'Error: Failed to create subcategory.';
	}
	header('Location: ../index.php');
}
