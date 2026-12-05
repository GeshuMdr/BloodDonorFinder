# Chapter 1: Introduction

## 1.1 Introduction

Blood donation is a part of healthcare. I have seen how donated blood helps patients who are undergoing surgery, who have been in accidents, who suffer from illnesses and who face other medical emergencies. Finding blood donors at the right time can be crucial when patients need urgent blood transfusions. In Nepal, finding blood donors can be challenging, especially during emergencies. Families of patients often call relatives, friends, hospitals, blood banks and social media groups to find people willing to donate blood. This search can take a time, especially when a specific blood group is needed or when suitable blood donors are hard to find.
To solve this problem, the Blood Donor Finder project plans a web-based application that links blood donors, patients family members, hospitals and administrators on one platform. This system will make it easier to find blood donors by letting users search for donors by blood group and district.
The proposed system lets blood donors register their details, manage their profiles and update when they are available. Requesters can search for blood donors, create emergency blood requests and track the status of those requests. The system will also check donor eligibility using the donation date, send SMS notifications to matching blood donors and give blood donors a choice to accept or decline requests. Hospital staff can update blood stock information, while administrators manage users and keep an eye on system activity.
Blood Donor Finder will be a web application, so users can open it on desktop or mobile browsers. I hope this project will improve the way people who need blood talk to people who want to donate, while keeping blood donor privacy safe and protecting information.
The system is meant to help the blood donation services in Nepal, not to replace hospitals, blood banks or the Nepal Red Cross Society. It will simply help connect blood donors with requesters. Medical screening, blood testing and the final decisions about donor eligibility and blood safety will stay in the hands of authorised healthcare professionals. Licensed blood banks.




## 1.2 Background of the Study

Blood donation is of course a vital part of the way in which healthcare services operate and in which lives are saved. Hospitals and health services need a continuous supply of donated blood in order to treat patients who have been involved in accidents, who are undergoing major surgery, who have blood disorders or who are in an emergency situation. Blood cannot be manufactured so healthcare services are entirely dependent on voluntary blood donors to provide the blood they require.

In Nepal blood donation is facilitated by the Nepal Red Cross Society, hospitals and various other health organisations. Blood donation drives and blood collection centres are all part of the process, but it can still be difficult to find a suitable donor for a particular blood group, particularly in an emergency. It can be even more difficult if the person requiring the blood is in a particular district or indeed in a particular area.

Normally people looking for a blood donor will rely on their own network of contacts, their family and friends, the hospital they are at, phone calls and social media. Those are the usual ways of going about it and they can be of some help but they don't really offer a centralised way of searching for donors. You can end up having to ring around a number of people before you find one who is both willing and suitable to give. That can be a real problem in an emergency where you're under time pressure.

The greater use of web-based technologies offers the potential to improve the way in which blood donors and requesters communicate. A centralised online system would make it much easier to search and sort donor information. A web-based system could allow registered donors to enter their blood group, location, contact details and availability to donate, thereby making it far easier for requesters to find a suitable donor.

The Blood Donor Finder project is intended to deal with these issues by creating a web-based platform which will link donors, requesters, hospital staff and administrators. It will enable users to search for potential donors by blood group and district, to raise an emergency blood request and to be notified of relevant requests. Donors will be able to manage their own profiles and respond to donation requests.

The project is to make the blood donor search process more organised, more accessible and more efficient through the use of web based technologies. It will be a communication and donor discovery platform to support the existing blood donation services in Nepal. It will not in any way replace the hospitals, blood banks or the medical professionals who are responsible for donor screening, blood testing and transfusion.




## 1.3 Problem

In Nepal, it can be difficult for a patient's family to locate appropriate blood donors. Often families must phone or use social media to ask friends, family and even hospitals or other people to locate a suitable donor. Unfortunately this can be both labour intensive and does not always successfully or rapidly locate a donor.

A key issue is that currently there is no centralised system which enables those wishing to locate donors to search according to desired criteria (for example, blood type and district). Consequently, those seeking donors may need to speak to various people or bodies in order to locate a suitable donor. This issue can be further exacerbated if a specific blood type is required and/or if the donors live in a different district.

Suitability and availability of blood donors is also an important issue. Even if an individual has previously registered as a blood donor, they may not be both available and suitable to donate at any given time. Furthermore, without knowledge of when people last donated blood and their current availability, time can be wasted communicating with those who cannot or do not wish to donate.

Alongside this, there is an issue around the confidentiality of donors. Donors can risk having their personal details misused or being disturbed by others if they are disseminated either publicly or via unreliable online communication. Hence, there is a requirement for a mechanism to facilitate communication between those seeking and those offering blood donations, but which also enables donors to manage how much of their personal information is made available.

The Blood Donor Finder project will develop a centralised web-based system. People will be able to register as blood donors and search for other donors by blood type and district. Users will also be able to place urgent blood donation requests and will then be alerted to relevant requests. Donors will then be able to agree or reject requests and, following agreement, their contact details will be provided to those requesting blood.

Overall, the key issue to be resolved concerns the efficient and easy location of appropriate blood donors, alongside the continued protection of donors' confidentiality. This project will explore whether a centralised web-based system can improve the structuring and ease of the processes involved in locating and communicating with blood donors.




## 1.4 Aim and Objectives

## 1.4.1 Aim

To create an interactive web-based system for the Nepalese population which assists in easily identifying suitable blood donors in times of need. It will enable communication to occur between blood donors, blood receivers and hospital and administration personnel. Users will be able to search for suitable donors by both blood group and area. Furthermore, users will have the facility to place and monitor blood requests. In addition, due consideration will be given to donor confidentiality and donor-blood receiver communication.

### 1.4.2 Objectives

The objectives of the Blood Donor Finder project are to:

1. Create a secure log-in and registration system so that donors, receivers, hospital and administration personnel can access the system in accordance with their role.

2. Create donor registration and profile updating functionality that will allow donors to input their blood group, district, last donation date and availability details.

3. Create a search function which will allow receivers to search for suitable donors by both blood group and district.

4. Create a blood request function which will allow receivers and hospital personnel to place blood requests and hence monitor these requests.

5. Create an assessment tool so that the system can analyse whether donors are eligible to donate blood in accordance with the suggested three month period between donations (to be verified with the appropriate blood donation body).

6. Incorporate an SMS system so that suitable and eligible donors can be notified of relevant blood requests. If SMS notification cannot be used then email notification will be provided.

7. Enable donors to approve or reject blood donation requests. Donors’ contact details will only be passed onto receivers once donors have approved a request.

8. Create hospital functionality to enable hospital authorised personnel to amend hospital blood levels and to confirm when blood requests have been met.

9. Introduce a mapping element, which will enable receivers to identify the areas in which suitable donors reside.

10. Create an administration section which will allow administrators to control and validate users, and to review both blood requests and donation data. Statistics surrounding blood requests and donations can also be analysed within this area.

11. Test and assess the system in relation to its functionality, usability and confidentiality.




## 1.5 Project Scope

The Blood Donor Finder will be a web application that enables those wishing to donate blood and also those wishing to obtain blood to effectively connect. This will enable donors, requesters, hospital personnel and administrators to engage and control processes associated with blood donation.

The system’s scope will contain these key functions:

### 1.5.1 User Registration and sign-in

Donors, requesters, hospital personnel and administrators will be able to either register or sign in to the system. Different functionality will be available depending on a user’s role and level of authorisation.

### 1.5.2 Donor Registration and profile control

Donors will be able to register and input data on themselves. Donors will also have the ability to edit their profile and control the confidentiality of personal information.

### 1.5.3 Blood donor searching

Requesters will be able to search for suitable donors and specify both the necessary blood type and area (particularly at a district level) in which donors are located. A map functionality will also be available to further assist with the identification of local potential donors.

### 1.5.4 Blood request

Requesters and hospital personnel can request specific quantities of blood of a particular blood type in a given location and by a specific deadline. Users will then be able to review the progress of their blood requests.

### 1.5.5 Donor suitability assessment

A suitability process will be implemented within the system to determine whether donors can donate blood. As a general principle, a minimum of three months should elapse between each blood donation. However, this must be confirmed with the relevant blood donation organisation. Those donors who are not deemed suitable by this process will not be alerted to blood requests.

### 1.5.6 SMS alerts and donor response

SMS alerts will be sent to suitable and appropriate donors notifying them of relevant blood requests. Donors can then agree or refuse to supply blood. Details of donors will only be released to requesters if donors agree to this. Where SMS functionality is not available, email alerts can be utilised instead.

### 1.5.7 Hospital blood inventory and request control

Hospital personnel will be able to amend a hospital’s blood inventory and control blood requests relating to that hospital. Personnel can also confirm when a hospital’s blood requests have been met.

### 1.5.8 Administration control

An administration interface will be available whereby the administrator can control user accounts, confirm users, review blood requests and investigate reported system misuse. Basic statistical data will also be presented in graphical chart format.

### 1.5.9 Web application design

The system will be designed to be compatible with web browsers accessed from desktops and also from mobile devices. If time and resource constraints permit, a Nepali language functionality may also be introduced.

### 1.5.10 Limitations

Whilst this system will facilitate connections between potential blood donors and those seeking blood, there are areas that will not fall within the remit of the project. These include:

- Conducting blood tests and screenings.

- Assessing the medical suitability of donors.

- Substituting for the Nepal Red Cross Society, hospitals and/or blood banks.

- Managing financial matters or payment.

- Creating dedicated Android and/or iOS mobile apps.

- Live GPS donor tracking.

As stated above, the true screening, donation, testing and transfusion of blood is the role of qualified medical personnel and licenced blood banks.





## 1.6 Significance

This project is significant as it intends to create a more structured and easily accessible method of locating blood donors in Nepal. Patients’ relatives can often struggle to locate appropriate donors quickly. This project seeks to ease the process of identifying donors as well as enhance communication between those who require and are able to donate blood.

There are several reasons why this project is significant:

### 1.6.1 Advantages for Blood Donors

A donor will be able to utilise the system to both create and edit a profile. They will then be able to respond to, and even reject, blood requirement messages. Furthermore, this system enables donors to regulate what information they wish to share.

### 1.6.2 Advantages for Requesters

Relatives of, and others who act on behalf of, patients will be able to search for potential donors according to both their blood type and area. They will also be able to issue and track messages for urgent blood. Thus, there may be less reliance on numerous phone calls and sporadic social media messages to locate donors.

### 1.6.3 Advantages for Hospitals

Members of hospital staff will be able to issue messages for blood, edit information regarding available blood and also track these messages. As such, this can enable hospitals to better structure and handle blood related information.

### 1.6.4 Advantages for Administrators

Within the administrative section of the system, those in control can edit users’ details and confirm their identities. They can also track messages for blood and analyse basic statistics. These functions will aid in the control and observation of the system.

### 1.6.5 Social Significance

This project wishes to stimulate blood donation by facilitating individuals’ ability to link with potential donors. Through increasing the ease of accessing and communicating regarding information on blood donors, it may therefore play a part in furthering current blood donation initiatives in Nepal. Nevertheless, it does not intend to act as an alternative to current blood donation bodies and will not alone address issues of blood scarcity.

### 1.6.6 Academic and Technical Significance

Academically, this project offers the chance to utilise and further develop software engineering skills. Throughout its creation, a variety of software engineering techniques are utilised including; requirement analysis, system design, databases, authorisation, searching, SMS and mapping. Software testing and usability analysis are also undertaken. Further still, real world skills relating to appropriately dealing with sensitive data and designing a system with recognised constraints are developed.





## 1.7 Constraints

There are a number of possible constraints which could influence the operation and success of the Blood Donor Finder. Technology, data, system and application scope can all be restricted in some way.

Constraints include:

### 1.7.1 Internet

As the system is intended to operate as a web-based application it will need to be accessed using a source of internet. Individuals in locations which either lack good internet provision or which have inconsistent provision may therefore struggle to effectively utilise the system, and carry out both donor searches and blood donation requests.

### 1.7.2 Donor Data

The data relating to donors will be dependent upon individuals updating their details within the system. Should people fail to continually update their availability, details and/or most recent donation date then the system may provide inaccurate data. Consequently, it is not possible for the system to fully assure that donors included in the database will both be available and prepared to donate blood when approached.

### 1.7.3 SMS Provision

The system’s alert function will rely on an external SMS provision. The cost of, and access to, SMS, alongside the quality of mobile telephone network provision and the functionality of the technology involved, can all impact on the effective operation of the alert function. Should it prove impossible to introduce SMS alerts, email alerts may be explored as an alternative.

### 1.7.4 Health and Blood Safety

Whilst the system can use an individual’s most recent donation date to conduct a rudimentary assessment of whether they are eligible to donate blood (based on the recommended minimum period between donations), it lacks the capacity to fully analyse an individual’s health and so confirm their suitability to donate. Proper assessment of donor health, along with blood testing and analysis of blood safety should be conducted by qualified medical personnel and licensed blood banks respectively.

### 1.7.5 Districtal Scope

Whilst the operation of the system will centre on assisting individuals to identify suitable donors based upon both blood group and location, there may be differences in the number of donors who are registered within different districts and locations. Locations where there is a smaller number of registered donors may therefore produce less effective donor search results and so limit the value of the system within these locations.

### 1.7.6 Mapping and Location

Information relating to locations will underpin the mapping functionality. External mapping provision, for example, that provided by OpenStreetMap, will also be utilised. Potential inaccuracy in location data, non-availability of mapping provision and/or technical complications surrounding the integration of mapping functionality may all influence the system’s ability to appropriately indicate local donors. If the mapping facility is not successfully introduced, an alternative solution will be to display a donor listing which incorporates districtal data.

### 1.7.7 System and Data Testing

As an academic project the system will be both developed and analysed within a constrained timescale. Moreover, whilst test scenarios will be devised, only a limited number of volunteer individuals will be used for testing. Consequently, the evaluation may not fully encapsulate the views and needs of all potential system users throughout Nepal.

### 1.7.8 System and Data

During system demonstration and testing, mainly artificial donor, blood request and stock data will be employed. This data will not relate to real donors, hospital stock and blood donation statistics. Hence, the project demonstration will not demonstrate how effectively the system operates within a genuine emergency context.





## Report structure

The report is structured in seven sections which detail each aspect of the design, development and evaluation process of Blood Donor Finder.

1. Introduction

This section introduces the Blood Donor Finder project and covers information about its background, issue, objective, aims, extent and constraints. It outlines the nature of the issue and highlights why this project has been created.

2. Literature Review

In this section relevant literature and current systems in relation to blood donation and donor management are evaluated. Past work in this area is examined, comparisons drawn between current practices and constraints of these are discussed, and the research gap which Blood Donor Finder intends to resolve is identified.

3. System Analysis

This section analyses the required features of the Blood Donor Finder system. Details of both the current and new systems are given. Functional and non-functional requirements are analysed and a feasibility study is undertaken. In addition, the differing requirements of donors, requesters, hospital personnel and administrators are explored.

4. System Design

Here details of the Blood Donor Finder design are outlined. This comprises information about the system’s structure, database, along with Entity Relationship Diagrams (ERD), Data Flow Diagrams (DFD) and UML diagrams. User interface designs are also described. Information regarding how each section of the system will communicate with one another is provided.

5. System Implementation

This section details how the application was actually developed. Details of the technologies, languages, frameworks and programmes employed are given. Furthermore, the realisation of the key system modules – user login, donor sign up, donor search, emergency request, alerts, hospital inventory and administration screen – are explained.

6. System Testing and Evaluation

In this section the testing and evaluation of the system is detailed. Test scenarios are described and test outcomes analysed. Errors discovered are explained together with remedial action taken. Usability is also evaluated. Findings are then compared to the project’s initial aims and acceptance criteria.

7. Conclusion and Future Recommendations

The concluding section of the report concisely outlines the project. Successes are highlighted and an assessment is made of whether the project’s aims were achieved. Constraints faced throughout the project are identified. Suggestions for further enhancements to the Blood Donor Finder are also given.