<?php

require "./emailContoller.php";

$mensaje = '<table>
											<thead>
												<td><img style="width: 100%;" src="https://www.autotrainacademy.com/assets/images/head_email.png"></td>
											</thead>
											<tbody>
												<tr>
                                                     <td style="text-align: center;" >
                                                        <h3>Bienvenido a un mundo de aprendizaje dise&ntilde;ado especialmente para ti:</h3>
                                                        <p><strong>Nombre del curso: </strong>course</p>
                                                        <p><strong>Tipo de Curso: </strong>type</p>
                                                        <p><strong>Hora Inicio: </strong>start_date</p>
                                                        <p><strong>Hora Fin: </strong>end_date</p>
                                                        <p><strong>Profesor: </strong>Rafael</p>
                                                        <p><strong>Muchas Gracias</strong></p>
                                                        <center><a style="color: #bd272c; text-decoration: underline;" text-decoration: underline;" href="https://www.autotrainacademy.com"><strong>Ingresa aqu&iacute;: autotrainacademy.com</strong></a></center>
													</td>
                                                </tr>
                                                <tr> 
                                                    <td>
                                                        <hr>
                                                        <p><strong>Usuario: </strong>1052982260</p>
                                                        <p><strong>Clave: </strong>1052982260</p>
                                                    </td>
                                                </tr>
											</tbody>
											<tfoot>
                                            <td>
                                                <img style="width: 100%;" src="https://www.autotrainacademy.com/assets/images/footer_email.png" >
                                            </td>
											</tfoot>
										</table>';
Email::mdlEmail($mensaje, "rasralh10@gmail.com", "LMS Isuzu", "");
